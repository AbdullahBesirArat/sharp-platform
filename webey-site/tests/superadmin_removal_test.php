<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
require_once $root . '/api/wb_response.php';

$pass = 0;
$fail = 0;

function check(string $name, bool $ok): void
{
    global $pass, $fail;
    if ($ok) {
        ++$pass;
        echo "  PASS  $name\n";
    } else {
        ++$fail;
        echo "  FAIL  $name\n";
    }
}

echo "== Removed and retained paths ==\n";
foreach (['api/superadmin', 'superadmin.html', 'superadmin-app.html', 'tools/create-superadmin.php'] as $path) {
    check("$path is absent", !file_exists("$root/$path") && !is_link("$root/$path"));
}
foreach ([
    'api/auth/login.php', 'api/user/login.php', 'api/mobile/auth/login.php',
    'api/mobile/business/auth/login.php', 'api/appointments/book.php',
    'api/appointments/create.php', 'api/appointments/status.php', 'api/appointments/export-ics.php',
] as $path) {
    check("$path exists", is_file("$root/$path"));
}

echo "== Source references ==\n";
$files = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
    static function (SplFileInfo $file) use ($root): bool {
        $path = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
        if ($file->isLink() || preg_match('~(?:^|/)\.~', $path)) {
            return false;
        }
        return !$file->isDir() || !in_array($path, ['tests', 'database/drafts'], true);
    }
));
$references = [];
foreach ($files as $file) {
    $path = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
    $extension = strtolower($file->getExtension());
    if ($path === 'README.md' || $path === 'SUPERADMIN_REMOVAL_CHANGES.md'
        || !in_array($extension, ['php', 'js', 'html', 'css', 'json', 'sql', 'xml', 'md', 'txt'], true)) {
        continue;
    }

    $source = file_get_contents($file->getPathname());
    if ($source === false) {
        $references[] = $path;
        continue;
    }
    if ($extension === 'php') {
        $source = implode('', array_map(
            static fn ($token) => is_array($token)
                ? (in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true) ? ' ' : $token[1])
                : $token,
            token_get_all($source)
        ));
    } elseif ($extension !== 'json') {
        $source = preg_replace('~<!--.*?-->|/\*.*?\*/|^[\t ]*(?://|--)[^\r\n]*~ms', ' ', $source);
    }
    if (preg_match('~wb_auth_superadmin|api/superadmin|superadmin\.html|create-superadmin~i', $source)) {
        $references[] = $path;
    }
}
check('legacy feature references are absent' . ($references ? ' in ' . implode(', ', $references) : ''), !$references);

echo "== Session and login guards ==\n";
foreach (['user_role', 'role'] as $key) {
    $_SESSION = [$key => 'superadmin', 'user_id' => 42, 'admin_id' => 7];
    _wb_block_legacy_superadmin_session();
    check("clears legacy session using $key", $_SESSION === []);
}
foreach (['admin', 'user', 'staff'] as $role) {
    $_SESSION = $original = ['user_role' => $role, 'user_id' => 42];
    _wb_block_legacy_superadmin_session();
    check("preserves $role session", $_SESSION === $original);
}
unset($_SESSION);

$sessionWrite = '~\$_SESSION\s*\[[^\]\r\n]+\]\s*=(?!=)~';
$rejection = <<<'REGEX'
~^([ \t]*)if\s*\([^\r\n]*\$user\['role'\]\s*===\s*'superadmin'\)\s*\{(.*?)^\1\}~ms
REGEX;
foreach (['login.php' => 'invalid_credentials', 'verify-otp.php' => 'expired'] as $file => $code) {
    $source = file_get_contents("$root/api/auth/$file");
    $hasWrite = preg_match($sessionWrite, $source, $write, PREG_OFFSET_CAPTURE);
    $hasRejection = preg_match($rejection, $source, $guard, PREG_OFFSET_CAPTURE);
    check("$file rejects legacy roles before writing a session", $hasWrite && $hasRejection
        && $guard[0][1] < $write[0][1] && str_contains($guard[2][0], "'$code'"));
}

$google = file_get_contents("$root/api/auth/google-login.php");
check('Google rejects mismatched roles through both lookup paths', !str_contains($google, 'superadmin')
    && substr_count($google, "!== 'admin'") >= 2
    && substr_count($google, "!== 'user'") >= 2
    && substr_count($google, "409, 'role_mismatch'") === 4);
$business = file_get_contents("$root/api/mobile/business/auth/login.php");
check('mobile business login only accepts admin', str_contains($business, "u.role IN ('admin')")
    && !str_contains($business, 'superadmin'));
$bearer = file_get_contents("$root/api/mobile/_auth.php");
check('bearer lookup checks current user role', str_contains($bearer, 'JOIN users u ON u.id = ms.user_id')
    && str_contains($bearer, "u.role <> 'superadmin'"));

echo "== Loopback HTTP ==\n";
if (!function_exists('proc_open')) {
    echo "  SKIP  Loopback HTTP checks require proc_open\n";
} else {
    $socket = @stream_socket_server('tcp://127.0.0.1:0');
    check('reserve a free loopback port', $socket !== false);
    if ($socket !== false) {
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        $null = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $server = @proc_open(
            [PHP_BINARY, '-n', '-S', $address, '-t', $root],
            [['pipe', 'r'], ['file', $null, 'w'], ['file', $null, 'w']],
            $pipes,
            $root
        );
        check('launch PHP built-in server', is_resource($server));
        if (is_resource($server)) {
            fclose($pipes[0]);
            try {
                $ready = false;
                for ($attempt = 0; $attempt < 50; ++$attempt) {
                    $connection = @stream_socket_client("tcp://$address", $errno, $error, 0.1);
                    if ($connection !== false) {
                        fclose($connection);
                        $ready = true;
                        break;
                    }
                    if (!proc_get_status($server)['running']) {
                        break;
                    }
                    usleep(50_000);
                }
                check('loopback server accepts connections', $ready);
                if ($ready) {
                    $context = stream_context_create(['http' => ['timeout' => 3, 'follow_location' => 0]]);
                    foreach ([
                        '/api/superadmin/stats.php' => 404,
                        '/superadmin.html' => 404,
                        '/tools/create-superadmin.php' => 404,
                        '/api/auth/login.php' => 405,
                    ] as $path => $status) {
                        $headers = @get_headers("http://$address$path", false, $context);
                        check("GET $path returns $status", $headers !== false
                            && preg_match("~^HTTP/\S+ $status(?: |$)~", $headers[0]) === 1);
                    }
                }
            } finally {
                proc_terminate($server);
                proc_close($server);
            }
        }
    }
}

echo "\nRESULT: $pass passed, $fail failed\n";
exit($fail === 0 ? 0 : 1);
