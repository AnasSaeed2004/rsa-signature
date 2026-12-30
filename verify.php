<?php
// Step 3: Verify the signature with the public key

// Read the message, the signature and the public key
$message = file_get_contents(__DIR__ . '/data/message.txt');
$signature = base64_decode(file_get_contents(__DIR__ . '/data/signature.txt'));
$publicKey = file_get_contents(__DIR__ . '/keys/public_key.pem');

// Returns 1 if valid, 0 if not valid, and -1 or false on error
$result = openssl_verify($message, $signature, $publicKey, OPENSSL_ALGO_SHA256);

echo 'Message: ' . $message . PHP_EOL;

if ($result === 1) {
    echo 'Result: The signature is VALID.' . PHP_EOL;
} elseif ($result === 0) {
    echo 'Result: The signature is NOT VALID.' . PHP_EOL;
} else {
    echo 'Error: could not verify the signature.' . PHP_EOL;
}.gitignore