<footer>
  <div class="footer-container">
    <div class="footer-section links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="/">Home</a></li>
        <li><a href="/menu">Menu</a></li>
        <li><a href="/about">About</a></li>
        <li><a href="/contact">Contact</a></li>
      </ul>
    </div>

    <div class="footer-section contact">
      <h4>Contact Us</h4>
      <p>📍 123 Sweet Street, Karachi, Pakistan</p>
      <p>📞 +92 300 1234567</p>
      <p>📧 hello@frostydelights.com</p>
    </div>

    <div class="footer-section social">
      <h4>Follow Us</h4>
      <div class="social-icons">
        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
        <a href="#"><i class="fa-brands fa-twitter"></i></a>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© <span id="year"></span> Frosty Delights | Designed with <span class="heart">❤️</span> by <strong>Soam</strong></p>
  </div>
</footer>

<script>
  document.getElementById('year').textContent = new Date().getFullYear();
</script>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap');

  footer {
    background: linear-gradient(135deg, #ffe0eb, #ffd6e8);
    color: #333;
    font-family: 'Poppins', sans-serif;
    padding-top: 40px;
    box-shadow: 0 -4px 10px rgba(0,0,0,0.05);
  }

  .footer-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 30px;
    padding: 0 60px 30px;
  }

  .footer-section h4 {
    margin-bottom: 12px;
    font-weight: 600;
    color: #d63384;
  }

  .footer-section p {
    font-size: 14px;
    line-height: 1.6;
  }

  .footer-section ul {
    list-style: none;
    padding: 0;
  }

  .footer-section ul li {
    margin-bottom: 8px;
  }

  .footer-section ul li a {
    color: #333;
    text-decoration: none;
    transition: 0.3s;
  }

  .footer-section ul li a:hover {
    color: #d63384;
    text-decoration: underline;
  }

  .social-icons {
    display: flex;
    gap: 12px;
    margin-top: 5px;
  }

  .social-icons a {
    color: #d63384;
    font-size: 18px;
    background: #fff;
    border-radius: 50%;
    padding: 8px;
    transition: 0.3s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }

  .social-icons a:hover {
    background: #d63384;
    color: #fff;
    transform: scale(1.1);
  }

  .footer-bottom {
    text-align: center;
    border-top: 1px solid rgba(0, 0, 0, 0.1);
    padding: 15px 10px;
    background: rgba(255, 255, 255, 0.4);
    font-size: 14px;
    color: #444;
  }

  .heart {
    color: #e63946;
    animation: pulse 1.5s infinite;
  }

  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.25); }
    100% { transform: scale(1); }
  }

  @media (max-width: 768px) {
    .footer-container {
      padding: 0 20px 30px;
      text-align: center;
    }
    .social-icons {
      justify-content: center;
    }
  }
</style>
