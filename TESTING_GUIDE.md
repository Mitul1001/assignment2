# Testing Guide
| Test | Action | Expected |
|---|---|---|
| Registration | Create valid customer | Account created |
| Duplicate email/phone | Register same details | Rejected by unique DB constraint |
| Login | Correct credentials | Role dashboard |
| Invalid login | Wrong password | Generic error |
| Access control | Customer opens admin.php | 403 access denied |
| Product | Admin adds SKU | Product created |
| Batch | Generate 5 codes | Five unique hashes inserted |
| Claim | Submit unused code | Exactly 10 points |
| Reuse | Submit same code again | No points; fraud log |
| Unknown code | Random token | No points; fraud log |
| Wallet | View activity | Earn entry visible |
| Redemption | Request affordable reward | Pending request, points reserved |
| Approve | Admin approves | Status approved |
| Reject | Admin rejects | Status rejected, points refunded |
| CSRF | Remove token from POST | 419 rejected |
| Mobile | Open on phone width | Responsive layout |
## Demo values
Product: Premium Rice 5kg / SKU RICE-5KG; batch DEMO-01; create reward cost 10 points to demonstrate redemption quickly.
