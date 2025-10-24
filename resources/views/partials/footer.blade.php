<footer>
  <p>© <span id="year"></span> Frosty Delights | Designed with ❤️ by Soam</p>
</footer>

<script>
  document.getElementById('year').textContent = new Date().getFullYear();
</script>

<style>
  footer {
    text-align: center;
    padding: 15px 0;
    background-color: #F8C8DC;
    font-weight: 500;
  }

  footer p {
    margin: 0;
  }
</style>
