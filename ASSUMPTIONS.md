# Assumptions
1. Each product box receives one unique 128-bit random code.
2. Codes are printed inside the box or under a scratch-off/tamper-evident seal.
3. Successful verification earns 10 points.
4. A customer must register and sign in before claiming.
5. Each code can be claimed only once globally.
6. The code proves possession of a factory-issued code, not payment itself. A production system may additionally require receipt or retailer verification.
7. Redemption is manual: points are reserved on request; approval fulfils the request and rejection refunds points.
8. Admin manages products, batches, rewards and approvals.
9. Phone numbers are unique; SMS OTP is outside this demo scope.
10. Raw tokens are shown once at generation and only their SHA-256 hashes are stored.
11. QR camera scanning uses a CDN library; manual code entry is the fallback.
12. Production requires HTTPS, MFA, rate limiting, backups, privacy policy, monitoring and security review.
