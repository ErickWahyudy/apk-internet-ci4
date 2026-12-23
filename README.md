# 🔐 SSO UMPO

SSO UMPO adalah sistem **Single Sign-On** yang memungkinkan pengguna login sekali untuk mengakses berbagai aplikasi di Universitas Muhammadiyah Ponorogo seperti PUSDA, PRIMA, dan sistem lainnya.

---

## 🌐 Arsitektur

- **SSO Server**: https://apps.umpo.ac.id
- **Client**:
  - JWT (PUSDA, PRIMA)
  - Session (Non-JWT)

---

## 🚀 Alur Singkat

1. User klik aplikasi di dashboard SSO
2. Redirect ke: /sso?redirect=CLIENT_URL
3. SSO Server kirim:

- `identifier` (user_id / nim / email)
- `auth_sso`
- `ts`
- `sig`

4. Client melakukan:

- Validasi timestamp (≤ 60 detik)
- Validasi signature

5. Jika valid → login (JWT / Session)

---

## 🔐 Keamanan

**Signature:**

🛠️ Endpoint Client
/sso-login → JWT login
/sso-login-session → Session login
/logout → Logout

⚠️ Catatan
Signature dibuat oleh SSO Server
Client hanya melakukan verifikasi & login lokal
