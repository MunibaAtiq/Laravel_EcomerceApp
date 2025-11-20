@include('Frontend.header')
<div class="container">
    <div class="row">
        <div class="col-8">
                <h2>Contact page</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum laboriosam sunt ea magnam eligendi vero odio voluptate sed qui aliquid.</p>
    <form action="{{route('conatct.store')}}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="">Name</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label for="">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label for="">Subject</label>
            <input type="text" name="subject" class="form-control">
        </div>
        <div class="mb-3">
            <label for="">Message</label>
            <textarea name="Message"  class="form-control" rows="4"></textarea>
        </div>
        <button type="submit" class="btn btn-info">COntact us</button>
    </form>

    <!-- SweetAlert Popup -->
    @if(session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Message Sent!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#DB7C37',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true
                });
            });
        </script>
    @endif
            </div>
        </div>
    </div>
    