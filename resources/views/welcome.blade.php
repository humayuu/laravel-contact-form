<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact me</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body>

    <div class="container">
        <div class="row m-5">
            <div class="col-6 mx-auto">
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <h1 class="text-center text-dark fw-bold mb-3"><i class="fa-regular fa-paper-plane"></i> Contact Us
                </h1>
                <div class="card shadow">
                    <div class="card-body">
                        <form method="POST" action="{{ route('contact.me') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label"><i class="fa-regular fa-address-card"></i> Full
                                    Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" autofocus>
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label"><i
                                        class="fa-regular fa-envelope"></i> Email address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" aria-describedby="emailHelp">
                                <div id="emailHelp" class="form-text">We'll never share your email with anyone else.
                                </div>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label"><i
                                        class="fa-regular fa-message"></i> Message</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" id="exampleFormControlTextarea1" name="message"
                                    rows="3"></textarea>
                                @error('message')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="exampleInputEmail1" class="form-label"><i class="fa-solid fa-paperclip"></i>
                                    Attachment</label>
                                <input type="file" class="form-control" name="file">
                            </div>
                            <div class="d-flex justify-content-center px-5">
                                <button type="submit" class="btn btn-lg btn-dark"><i
                                        class="fa-regular fa-envelope"></i>
                                    Send Email</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
