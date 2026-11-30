# Viva Explanation
**Problem:** Factory wants repeat purchases and a way to reward customers. Each box has a unique code; verified code claims earn points.
**Purchase proof:** Customer enters/scans a code inside the box or under a scratch-off label. Server checks the hash exists and is unused. This proves possession of an authentic code, not independently that payment happened; receipt/retailer verification can strengthen it.
**Fraud prevention:** random_bytes(16) creates 128-bit unpredictable tokens; only SHA-256 hashes are stored. A database transaction plus SELECT FOR UPDATE locks the code row. Only status=unused can be changed to claimed. A duplicate gets no points and is logged.
**Points:** Ledger transactions are the source of truth. Customers cannot set balances. A successful claim and its +10 transaction happen atomically.
**Redemption:** Request reserves points with a spend ledger entry. Admin approves or rejects. Rejection creates a refund entry.
**Admin monitoring:** Dashboard statistics, products, batches, customers, rewards, redemption decisions and fraud log.
**Security:** PDO prepared statements, password hashing, session regeneration, role checks, CSRF token, unique indexes, foreign keys, random tokens and transaction locks.
**AI-assisted development defence:** AI helped scaffold design/code/docs; I checked assumptions, tested one-time claims, role access, duplicate codes and refund workflow. AI output must be validated.
**Limitations:** exposed QR can be copied; use hidden scratch labels, rate limiting, OTP, HTTPS, MFA and retail receipt validation in production.
