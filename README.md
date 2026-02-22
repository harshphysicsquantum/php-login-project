# PHP Login Project

A simple PHP login system built with HTML and PHP. This project demonstrates:

- Handling HTML forms with PHP  
- Conditional login logic  
- Redirecting users based on credentials (admin/user)  
- Using reusable header and footer includes  
- Fun twist: “Click to know more” link redirects to a youtube video.  

---

## Tech Used

- PHP  
- HTML  

No JavaScript or CSS required — purely backend-focused.

---

## How to Run

1. Install [XAMPP](https://www.apachefriends.org/index.html) or another local PHP server.  
2. Clone this repository
3. Place the folder in your server root (htdocs for XAMPP).
4. Open in browser: http://localhost/php-login-project/index.php
5. Login with credentials:
Admin: admin / admin
User: any other username/password
6. After login, click “Click to know more” for a fun surprise.

## Notes
This project is educational/demo only.
All credentials are hardcoded for demonstration.
No real user data is stored.

## Future Improvements
Connect to a database to store users securely.
Use password_hash() and password_verify() for password security.
Implement session-based login for persistent authentication.
Improve form validation and input sanitization.