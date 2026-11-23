<footer>
    <div class="contact-info">
      <h3>Contáctanos</h3>
      <p>Teléfono: (962) 456-7890</p>
      <p>Correo electrónico: contacto@escolares.com</p>
      <p>Dirección: Tapachula, Chiapas, México</p>
    </div>
    <div class="social-media">
      <h3>Síguenos en</h3>
      <ul>
        <li><a href="https://www.facebook.com/" target="_blank">Facebook</a></li>
        <li><a href="https://twitter.com/" target="_blank">Twitter</a></li>
        <li><a href="https://www.instagram.com/" target="_blank">Instagram</a></li>
        <li><a href="https://www.linkedin.com/company/" target="_blank">LinkedIn</a></li>
      </ul>
    </div>
  </footer>
  <script>
document.addEventListener("DOMContentLoaded", () => {

    const toggler = document.querySelector(".navbar_container-toggler");
    const navigation = document.querySelector(".navbar_navigation");

    toggler.addEventListener("click", () => {
        navigation.classList.toggle("active");
    });

});
</script>
</body>
</html>