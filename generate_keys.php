<?php
// Step 1: Generate an RSA key pair (private key + public key)

// XAMPP on Windows needs the path of the OpenSSL config file
$paths = [
    'C:/xampp/php/extras/ssl/openssl.cnf',
    'C:/xampp/php/extras/openssl/openssl.cnf',
    'C:/xampp/apache/conf/openssl.cnf',
];

$config = [
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
];

foreach ($paths as $path) {
    if (file_exists($path)) {
        $config['config'] = $path;
        break;
    }
}

// Create the key pair
$keyPair = openssl_pkey_new($config);

if ($keyPair === false) {
    exit('Error: could not create the keys. ' . openssl_error_string() . PHP_EOL);
}

// Get the private key and the public key as text
openssl_pkey_export($keyPair, $privateKey, null, $config);
$details = openssl_pkey_get_details($keyPair);
$publicKey = $details['key'];

// Create the keys folder if it does not exist
$keysDir = __DIR__ . '/keys';
if (!is_dir($keysDir)) {
    mkdir($keysDir);
}

// Save each key in a file
file_put_contents($keysDir . '/private_key.pem', $privateKey);
file_put_contents($keysDir . '/public_key.pem', $publicKey);

echo 'RSA keys created successfully.' . PHP_EOL;
echo 'Key size: ' . $details['bits'] . ' bits' . PHP_EOL;
echo 'Files: private_key.pem, public_key.pem' . PHP_EOL;