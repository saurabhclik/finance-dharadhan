<footer class="footer">
   <div class="container">
    <div class="row">

        <!-- Logo + Social -->
        <div class="col-lg-3 col-md-6 mb-4">
            <img src="{{ asset('images/logo.png')}}"height="70px" class="footer-logo" alt="Logo">
            
            <div class="social-icons mt-3">
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#" style="background:#e76f51;"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <!-- Dharadhan -->
      <div class="col-lg-3 col-md-6 mb-4">
    <h5>Dharadhan</h5>
    @foreach($footer['services'] ?? [] as $service)
        <a href="#">{{ $service }}</a>
    @endforeach
</div>


     <div class="col-lg-2 col-md-6 mb-4">
    <h5>Company</h5>
    @foreach($footer['company_links'] ?? [] as $link)
        <a href="#">{{ $link }}</a>
    @endforeach
</div>


        <!-- Legal -->
       <div class="col-lg-2 col-md-6 mb-4">
    <h5>Legal</h5>
    @foreach($footer['legal_links'] ?? [] as $link)
        <a href="#">{{ $link }}</a>
    @endforeach
</div>


        <!-- Contact -->
        <div class="col-lg-2 col-md-6 mb-4">
            <h5>Contact US</h5>
            <p><i class="fa-regular fa-envelope contact-icon"></i>{{ $footer['email'] ?? '' }}</p>
            <p><i class="fa-solid fa-phone contact-icon"></i>{{ $footer['phone'] ?? '' }}</p>
        </div>

    </div>

    <div class="footer-bottom">
        {{ $footer['copyright'] ?? '' }}
    </div>

  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>