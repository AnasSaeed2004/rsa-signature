<?php
// Step 2: Sign a message with the private key

$message = 'Transfer $1000 to Mark';

// Read the private key from its file
$privateKey = file_get_contents(__DIR__ . '/keys/private_key.pem');

// Hash the message with SHA-256 and sign the hash with the private key
$ok = openssl_sign($message, $signature, $privateKey, OPENSSL_ALGO_SHA256);

if (!$ok) {
    exit('Error: could not sign the message.' . PHP_EOL);
}

// Create the data folder if it does not exist
$dataDir = __DIR__ . '/data';
if (!is_dir($dataDir)) {
    mkdir($dataDir);
}

// Save the message and the signature (Base64 makes it readable text)
file_put_contents($dataDir . '/message.txt', $message);
file_put_contents($dataDir . '/signature.txt', base64_encode($signature));

echo 'Message: ' . $message . PHP_EOL;
echo 'SHA-256 hash: ' . hash('sha256', $message) . PHP_EOL;
echo 'Signature: ' . base64_encode($signature) . PHP_EOL;
echo 'The message was signed successfully.' . PHP_EOL;