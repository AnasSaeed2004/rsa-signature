# RSA Digital Signature in PHP

A simple digital signature example using RSA and the PHP OpenSSL extension.
Software Security (SDEV 4303), Chapter 02: Cryptographic Tools.

## Files

| File | What it does |
|---|---|
| `generate_keys.php` | Creates a 2048-bit RSA key pair |
| `sign.php` | Signs a message with the private key |
| `verify.php` | Verifies the signature with the public key |
| `keys/` | Contains the RSA keys |
| `data/` | Contains the message and its signature |

## Requirements

- PHP 8 with the OpenSSL extension (included in XAMPP)

## How to run

```
php generate_keys.php
php sign.php
php verify.php
```

To test a changed message, edit `data/message.txt` and run `php verify.php` again. The result will be NOT VALID.

## Note

The private key in `keys/` is a test key made only for this assignment. In a real system, the private key must stay secret and must never be uploaded. Run `generate_keys.php` to create your own keys.

## Reference

- PHP Manual, openssl_sign: https://www.php.net/manual/en/function.openssl-sign.php
- PHP Manual, openssl_verify: https://www.php.net/manual/en/function.openssl-verify.php
