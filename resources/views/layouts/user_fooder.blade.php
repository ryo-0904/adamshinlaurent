<!--footer-->
<footer class="footer text-center py-4">
    <div class="container">

        <!-- SNSアイコン -->
        <div class="footer-sns mb-3">
            <a href="https://x.com/" target="_blank" class="mx-2 text-white">
                <i class="fab fa-x-twitter fa-lg"></i>
            </a>
            <a href="https://www.instagram.com/" target="_blank" class="mx-2 text-white">
                <i class="fab fa-instagram fa-lg"></i>
            </a>
            <a href="https://www.youtube.com/" target="_blank" class="mx-2 text-white">
                <i class="fab fa-youtube fa-lg"></i>
            </a>
        </div>

        <!-- コピーライト -->
        <div class="copyright">
            <p class="mb-0 small">
                Copyright 2025 &copy; {{ config('app.name') }} All rights reserved.
            </p>
        </div>

    </div>

    @include('layouts.ga')
</footer>

<!--scroll to top-->
<div class="scroll-top">
    <i class="fa fa-angle-up" aria-hidden="true"></i>
</div>
