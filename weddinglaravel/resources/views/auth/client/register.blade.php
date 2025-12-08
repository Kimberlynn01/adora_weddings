<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register Client</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
        }

        .half {
            display: flex;
            min-height: 100vh;
        }

        /* Gambar Latar Belakang */
        .half .bg {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            flex: 1;
        }

        /* Konten Form */
        .half .contents {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .half .contents .container {
            width: 100%;
            padding: 20px;
        }

        .half .contents .col-md-7 {
            /* Batas max-width dihilangkan agar form 2 kolom bisa melebar */
            width: 100%;
            max-width: 700px;
            /* Batasan baru agar form tidak terlalu lebar */
            padding: 0 15px;
        }

        /* CSS tambahan untuk tampilan yang lebih bersih */
        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 5px;
            padding: 15px;
            border: 1px solid #ced4da;
        }

        .btn-primary {
            background-color: #6a67f8;
            border-color: #6a67f8;
            padding: 12px 25px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #5552f5;
            border-color: #5552f5;
        }
    </style>
</head>

<body>

    <div class="half">
        <div class="bg order-1 order-md-2" style="background-image: url('{{ asset('asset/img/bg_1.jpg') }}');">
        </div>

        <div class="contents order-2 order-md-1">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-md-7">
                        <h3>Register</h3>
                        <p class="mb-4 text-muted">Akses cepat ke aplikasi Anda. Silakan masukkan data pendaftaran.</p>

                        <form method="POST" action="{{ route('client.register.post') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group first">
                                        <label for="name_engaged">Name Engaged</label>
                                        <input type="text" name="name_engaged" id="name_engaged" class="form-control"
                                            placeholder="Name Man & Name Woman" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group first">
                                        <label for="name">Name</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            placeholder="Your full name" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group first">
                                        <label for="email">Email Address</label>
                                        <input type="email" name="email" id="email" class="form-control"
                                            placeholder="your-email@example.com" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group first">
                                        <label for="profile_picture">Profile Picture</label>
                                        <input type="file" name="profile_picture" id="profile_picture"
                                            class="form-control" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group last mb-3">
                                        <label for="password">Password</label>
                                        <input type="password" name="password" id="password" class="form-control"
                                            placeholder="Your Password" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group last mb-3">
                                        <label for="password_confirmation">Confirm Password</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            class="form-control" placeholder="Repeat Password" required />
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex mb-3 align-items-center">

                                <span class="ms-auto"><a href="{{ route('client.login') }}"
                                        class="forgot-pass text-body">Login?</a></span>
                            </div>

                            <button type="submit" class="btn btn-block btn-primary">Register</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

</body>

</html>
