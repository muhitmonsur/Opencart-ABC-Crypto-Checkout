# Changelog

## 1.0.1 (2026-12-16)

### Security
- Payment callback (IPN) now rejects every request while the API public key or secret key is not configured. Previously, a store that had never saved its API credentials verified callbacks against empty values, so an unauthenticated visitor could forge a callback and mark an order as paid.
- Payment callback now only updates orders that were placed with the ABC Crypto Checkout payment method, and does nothing if no "Order status" has been selected in the extension settings.
- The callback is authenticated (public key and HMAC signature) before any of its content is acted on, the public key is compared in constant time, and malformed `Authorization` headers are rejected.
- Outgoing payment requests are refused while the API credentials are not configured.

Thanks to Naoki Kawahigashi for reporting this issue (via WPScan).

## 1.0.0
- Initial release.
