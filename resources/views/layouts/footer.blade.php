<!-- partial:partials/_footer.html -->
<footer class="footer py-4 bg-white border-top mt-5">
    <div class="container-fluid d-sm-flex justify-content-center justify-content-sm-between align-items-center">
        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block font-weight-medium">Copyright © {{date('Y')}} <strong>BTCS (Bubere Technology Consulting Services)</strong>. All rights reserved.</span>
        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center text-muted small">Global Education & Technology Solutions</span>
    </div>
</footer>


<!-- sending poup for after submiting form -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
    <script>
        Swal.fire({
            title: 'Success!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: 'OK'
        });
    </script>
@endif
