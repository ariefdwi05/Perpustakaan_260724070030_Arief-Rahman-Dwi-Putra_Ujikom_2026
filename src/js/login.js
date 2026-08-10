$(document).ready(function () {

    console.log('login.js berhasil dijalankan');

    $('#loginForm').on('submit', function (e) {

        e.preventDefault();

        console.log('Form login disubmit');


        // =========================
        // AMBIL DATA
        // =========================

        const username = $('#username').val().trim();
        const password = $('#password').val();

        const alertBox = $('#loginAlert');
        const btnLogin = $('#btnLogin');
        const btnLoginText = $('#btnLoginText');


        // =========================
        // RESET ALERT
        // =========================

        alertBox
            .addClass('d-none')
            .removeClass('alert-success alert-danger')
            .html('');


        // =========================
        // VALIDASI USERNAME
        // =========================

        if (username === '') {

            alertBox
                .removeClass('d-none')
                .addClass('alert-danger')
                .html(
                    '<i class="bi bi-exclamation-triangle-fill me-2"></i>' +
                    'Username wajib diisi.'
                );

            $('#username').focus();

            return;
        }


        // =========================
        // VALIDASI PASSWORD
        // =========================

        if (password === '') {

            alertBox
                .removeClass('d-none')
                .addClass('alert-danger')
                .html(
                    '<i class="bi bi-exclamation-triangle-fill me-2"></i>' +
                    'Password wajib diisi.'
                );

            $('#password').focus();

            return;
        }


        // =========================
        // DISABLE BUTTON
        // =========================

        btnLogin.prop('disabled', true);

        btnLoginText.html(
            '<span class="spinner-border spinner-border-sm me-2"></span>' +
            'Memproses...'
        );


        // =========================
        // AJAX LOGIN
        // =========================

        $.ajax({

            url: 'src/controller/loginController.php',

            type: 'POST',

            dataType: 'json',

            data: {
                username: username,
                password: password
            },


            // =========================
            // JIKA RESPONSE BERHASIL
            // =========================

            success: function (response) {

                console.log('Response Controller:', response);


                if (response.status === 'success') {

                    alertBox
                        .removeClass('d-none alert-danger')
                        .addClass('alert-success')
                        .html(
                            '<i class="bi bi-check-circle-fill me-2"></i>' +
                            response.message
                        );


                    // Redirect Dashboard
                    setTimeout(function () {

                        window.location.href =
                            'src/view/dashboard.php';

                    }, 500);


                } else {

                    // =========================
                    // LOGIN GAGAL
                    // =========================

                    alertBox
                        .removeClass('d-none alert-success')
                        .addClass('alert-danger')
                        .html(
                            '<i class="bi bi-exclamation-triangle-fill me-2"></i>' +
                            response.message
                        );


                    btnLogin.prop('disabled', false);

                    btnLoginText.html(
                        '<i class="bi bi-box-arrow-in-right me-2"></i>' +
                        'Sign In'
                    );

                }

            },


            // =========================
            // AJAX ERROR
            // =========================

            error: function (xhr, status, error) {

                console.error('AJAX ERROR');
                console.error('Status:', status);
                console.error('Error:', error);
                console.error('Response:', xhr.responseText);


                let pesan = 'Terjadi kesalahan pada server.';


                // Coba membaca response JSON
                try {

                    const response =
                        JSON.parse(xhr.responseText);

                    if (response.message) {

                        pesan = response.message;

                    }

                } catch (e) {

                    console.error(
                        'Response bukan JSON:',
                        xhr.responseText
                    );

                }


                alertBox
                    .removeClass('d-none alert-success')
                    .addClass('alert-danger')
                    .html(
                        '<i class="bi bi-x-circle-fill me-2"></i>' +
                        pesan
                    );


                btnLogin.prop('disabled', false);

                btnLoginText.html(
                    '<i class="bi bi-box-arrow-in-right me-2"></i>' +
                    'Sign In'
                );

            }

        });

    });

});

