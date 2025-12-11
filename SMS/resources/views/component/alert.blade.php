<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- ✅ Success --}}
@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: "Success!",
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 1800
        });
    </script>
@endif

{{-- ⚠️ Error --}}
@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: "Error!",
            text: "{{ session('error') }}",
            showConfirmButton: true
        });
    </script>
@endif

{{-- 🔔 Info --}}
@if(session('info'))
    <script>
        Swal.fire({
            icon: 'info',
            title: "Notice",
            text: "{{ session('info') }}",
        });
    </script>
@endif

{{-- 🚨 Warning --}}
@if(session('warning'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: "Warning!",
            text: "{{ session('warning') }}",
        });
    </script>
@endif

{{-- 🗑️ Delete Confirmation Global --}}
<script>
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');

        Swal.fire({
            title: 'Are You Sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
</script>
