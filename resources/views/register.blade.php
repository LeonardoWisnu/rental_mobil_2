<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Registrasi</title>

        <!-- Google Font: Source Sans Pro -->
        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback"
        />
        <!-- Font Awesome -->
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        />
        <!-- icheck bootstrap -->
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/icheck-bootstrap/3.0.1/icheck-bootstrap.min.css"
        />
        <!-- Theme style -->
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.0.0/css/adminlte.min.css"
        />
        <!-- Bootstrap CSS -->
        <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
            integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
            crossorigin="anonymous"
        />
        <style>
            /* Gaya untuk pop-up */
            .popup {
                display: none;
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                padding: 20px;
                background-color: #fff;
                border: 1px solid #ccc;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                z-index: 1000;
            }

            /* Gaya untuk latar belakang transparan */
            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }
        </style>
    </head>

    <body
        class="hold-transition register-page"
        style="background: url(../img/Baground.png); background-size: cover"
    >
        <div class="register-box">
            <div class="card card-outline card-primary mt-3">
                <div class="card-header text-center">
                    <a href="{{ route('landingpage') }}" class="h1"
                        ><b>KEDAN TRANS AND TOUR</b></a
                    >
                </div>
                <div class="card-body">
                    <p class="login-box-msg">Daftar</p>

                    <form action="/registeruser" method="post">
                        @csrf @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $item)
                                <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif @if (Session::get('success'))
                        <div
                            class="alert alert-success alert-dismissible fade show"
                        >
                            <ul>
                                <li>{{ Session::get('success') }}</li>
                            </ul>
                        </div>
                        @endif

                        <div class="input-group mb-3">
                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                placeholder="Nama"
                                @required(true)
                            />
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-user"></span>
                                </div>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <input
                                type="email"
                                class="form-control"
                                name="email"
                                placeholder="Email"
                                @required(true)
                            />
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                placeholder="Kata Sandi"
                                @required(true)
                            />
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock"></span>
                                </div>
                            </div>
                        </div>

                        <div class="input-group mb-3">
                            <input
                                type="number"
                                class="form-control"
                                name="nik"
                                placeholder="NIK"
                                @required(true)
                            />
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-id-card"></span>
                                </div>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <input
                                type="text"
                                class="form-control"
                                name="alamat"
                                placeholder="Alamat"
                                @required(true)
                            />
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-home"></span>
                                </div>
                            </div>
                        </div>

                        <div class="input-group mb-3">
                            <input
                                type="number"
                                class="form-control"
                                name="notelepon"
                                placeholder="No Telepon"
                                @required(true)
                            />
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-phone"></span>
                                </div>
                            </div>
                        </div>

                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <input
                                        type="checkbox"
                                        aria-label="Checkbox for following text input"
                                        name="syarat"
                                        @required(true)
                                    />
                                </div>
                            </div>
                            <label class="form-control" id="syaratLabel">
                                <a
                                    data-toggle="modal"
                                    data-target="#detail-modal"
                                >
                                    Syarat dan Ketentuan
                                </a>
                            </label>
                        </div>

                        <!-- ... (Submit button and login link) ... -->

                        <div class="input-group mb-3">
                            <button
                                type="submit"
                                class="btn btn-primary btn-block"
                                style="background-color: #ff6e31"
                            >
                                Register
                            </button>
                        </div>
                    </form>
                    <div style="text-align: center">
                        <a href="{{ route('login') }}" class="member-link"
                            >Sudah Menjadi Member?</a
                        >
                    </div>
                </div>
            </div>
        </div>

        <!-- Pop-up dan latar belakang transparan -->

        <!-- Modal -->
        <div
            class="modal fade"
            id="detail-modal"
            tabindex="-1"
            aria-labelledby="exampleModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">
                            Syarat dan Ketentuan
                        </h5>
                        <button
                            type="button"
                            class="close"
                            data-dismiss="modal"
                            aria-label="Close"
                        >
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>- Harus memiliki akun</p>
                        <p>- Booking max 1 hari sebelum rental dimulai</p>
                        <p>
                            - Pembayaran lunas dari total rental (upload bukti
                            transaksi)
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-primary"
                            data-dismiss="modal"
                        >
                            Kembali
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <!-- Bootstrap 4 -->
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
        <!-- AdminLTE App -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.0.0/js/adminlte.min.js"></script>
    </body>
</html>
