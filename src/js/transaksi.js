$(document).ready(function () {


    /*
    |--------------------------------------------------------------------------
    | CONTROLLER
    |--------------------------------------------------------------------------
    */

    const controller =
        '../controller/transaksiController.php';


    /*
    |--------------------------------------------------------------------------
    | MODAL
    |--------------------------------------------------------------------------
    */

    const modalTransaksi =
        new bootstrap.Modal(
            document.getElementById(
                'modalTransaksi'
            )
        );


    const modalEdit =
        new bootstrap.Modal(
            document.getElementById(
                'modalEdit'
            )
        );


    /*
    |--------------------------------------------------------------------------
    | LOAD AWAL
    |--------------------------------------------------------------------------
    */

    loadTransaksi();

    loadMahasiswa();

    loadBuku();


    /*
    |--------------------------------------------------------------------------
    | TOMBOL TAMBAH
    |--------------------------------------------------------------------------
    */

    $('#btnTambah').click(function () {

        $('#formTransaksi')[0].reset();


        $('#tanggal_pinjam').val(
            getToday()
        );


        modalTransaksi.show();

    });


    /*
    |--------------------------------------------------------------------------
    | SIMPAN TRANSAKSI
    |--------------------------------------------------------------------------
    */

    $('#formTransaksi').submit(function (e) {

        e.preventDefault();


        const formData =
            new FormData(this);


        formData.append(
            'cmd',
            'saveTransaksi'
        );


        $('#btnSimpan')
            .prop(
                'disabled',
                true
            )
            .html(
                '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...'
            );


        $.ajax({

            url:
                controller,

            type:
                'POST',

            data:
                formData,

            processData:
                false,

            contentType:
                false,

            dataType:
                'json',


            success:
                function (response) {


                    if (
                        response.status ===
                        'success'
                    ) {


                        Swal.fire({

                            icon:
                                'success',

                            title:
                                'Berhasil',

                            text:
                                response.message,

                            timer:
                                1500,

                            showConfirmButton:
                                false

                        });


                        modalTransaksi.hide();


                        $('#formTransaksi')[0]
                            .reset();


                        loadTransaksi();

                        loadBuku();


                    } else {


                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Gagal',

                            text:
                                response.message

                        });

                    }

                },


            error:
                function (xhr) {

                    console.log(
                        xhr.responseText
                    );


                    Swal.fire({

                        icon:
                            'error',

                        title:
                            'Error',

                        text:
                            'Terjadi kesalahan pada server.'

                    });

                },


            complete:
                function () {

                    $('#btnSimpan')
                        .prop(
                            'disabled',
                            false
                        )
                        .html(
                            '<i class="bi bi-save me-1"></i> Simpan Peminjaman'
                        );

                }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | EDIT JATUH TEMPO
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '.btn-edit',
        function () {


            const id =
                $(this).data(
                    'id'
                );


            const tanggal =
                $(this).data(
                    'jatuh-tempo'
                );


            $('#edit_id_transaksi')
                .val(
                    id
                );


            $('#edit_tanggal_jatuh_tempo')
                .val(
                    tanggal
                );


            modalEdit.show();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | SIMPAN EDIT
    |--------------------------------------------------------------------------
    */

    $('#formEdit').submit(function (e) {

        e.preventDefault();


        const formData =
            new FormData(this);


        formData.append(
            'cmd',
            'updateTransaksi'
        );


        $.ajax({

            url:
                controller,

            type:
                'POST',

            data:
                formData,

            processData:
                false,

            contentType:
                false,

            dataType:
                'json',


            success:
                function (response) {


                    if (
                        response.status ===
                        'success'
                    ) {


                        Swal.fire({

                            icon:
                                'success',

                            title:
                                'Berhasil',

                            text:
                                response.message,

                            timer:
                                1500,

                            showConfirmButton:
                                false

                        });


                        modalEdit.hide();


                        loadTransaksi();


                    } else {


                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Gagal',

                            text:
                                response.message

                        });

                    }

                }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | KEMBALIKAN BUKU
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '.btn-kembali',
        function () {


            const id =
                $(this).data(
                    'id'
                );


            const judul =
                $(this).data(
                    'judul'
                );


            Swal.fire({

                title:
                    'Kembalikan Buku?',

                text:
                    'Buku "' +
                    judul +
                    '" akan ditandai sebagai dikembalikan.',

                icon:
                    'question',

                showCancelButton:
                    true,

                confirmButtonText:
                    'Ya, Kembalikan',

                cancelButtonText:
                    'Batal',

                confirmButtonColor:
                    '#198754'

            }).then(function (result) {


                if (
                    result.isConfirmed
                ) {


                    $.ajax({

                        url:
                            controller,

                        type:
                            'POST',

                        data: {

                            cmd:
                                'kembalikanBuku',

                            id_transaksi:
                                id,

                            tanggal_kembali:
                                getToday()

                        },

                        dataType:
                            'json',


                        success:
                            function (
                                response
                            ) {


                                if (
                                    response.status ===
                                    'success'
                                ) {


                                    let pesan =
                                        response.message;


                                    if (
                                        response.denda >
                                        0
                                    ) {

                                        pesan +=
                                            ' Denda: Rp ' +
                                            formatRupiah(
                                                response.denda
                                            );

                                    }


                                    Swal.fire({

                                        icon:
                                            'success',

                                        title:
                                            'Berhasil',

                                        text:
                                            pesan,

                                        timer:
                                            2000,

                                        showConfirmButton:
                                            false

                                    });


                                    loadTransaksi();


                                    loadBuku();


                                } else {


                                    Swal.fire({

                                        icon:
                                            'error',

                                        title:
                                            'Gagal',

                                        text:
                                            response.message

                                    });

                                }

                            }

                    });

                }

            });

        }
    );


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '.btn-delete',
        function () {


            const id =
                $(this).data(
                    'id'
                );


            Swal.fire({

                title:
                    'Hapus Transaksi?',

                text:
                    'Data transaksi akan dihapus.',

                icon:
                    'warning',

                showCancelButton:
                    true,

                confirmButtonText:
                    'Ya, Hapus',

                cancelButtonText:
                    'Batal',

                confirmButtonColor:
                    '#dc3545'

            }).then(function (result) {


                if (
                    result.isConfirmed
                ) {


                    $.ajax({

                        url:
                            controller,

                        type:
                            'POST',

                        data: {

                            cmd:
                                'deleteTransaksi',

                            id_transaksi:
                                id

                        },

                        dataType:
                            'json',


                        success:
                            function (
                                response
                            ) {


                                if (
                                    response.status ===
                                    'success'
                                ) {


                                    Swal.fire({

                                        icon:
                                            'success',

                                        title:
                                            'Berhasil',

                                        text:
                                            response.message,

                                        timer:
                                            1500,

                                        showConfirmButton:
                                            false

                                    });


                                    loadTransaksi();


                                    loadBuku();


                                } else {


                                    Swal.fire({

                                        icon:
                                            'error',

                                        title:
                                            'Gagal',

                                        text:
                                            response.message

                                    });

                                }

                            }

                    });

                }

            });

        }
    );

});


/*
|--------------------------------------------------------------------------
| LOAD TRANSAKSI
|--------------------------------------------------------------------------
*/

function loadTransaksi()
{

    $.ajax({

        url:
            '../controller/transaksiController.php',

        type:
            'GET',

        data: {

            cmd:
                'getTransaksi'

        },

        dataType:
            'json',


        success:
            function (response) {


                let html = '';


                let total =
                    0;

                let dipinjam =
                    0;

                let dikembalikan =
                    0;

                let terlambat =
                    0;


                if (
                    response.status !==
                    'success'
                ) {

                    $('#dataTransaksi')
                        .html(`

                            <tr>

                                <td
                                    colspan="9"
                                    class="text-center text-danger"
                                >

                                    ${response.message}

                                </td>

                            </tr>

                        `);

                    return;

                }


                response.data.forEach(
                    function (
                        transaksi,
                        index
                    ) {


                        total++;


                        if (
                            transaksi.status ===
                            'Dipinjam'
                        ) {

                            dipinjam++;

                        }


                        if (
                            transaksi.status ===
                            'Dikembalikan'
                        ) {

                            dikembalikan++;

                        }


                        if (
                            transaksi.status ===
                            'Terlambat'
                        ) {

                            terlambat++;

                        }


                        let statusBadge =
                            '';


                        if (
                            transaksi.status ===
                            'Dipinjam'
                        ) {

                            statusBadge = `

                                <span class="badge text-bg-warning">

                                    Dipinjam

                                </span>

                            `;

                        }


                        else if (
                            transaksi.status ===
                            'Dikembalikan'
                        ) {

                            statusBadge = `

                                <span class="badge text-bg-success">

                                    Dikembalikan

                                </span>

                            `;

                        }


                        else {

                            statusBadge = `

                                <span class="badge text-bg-danger">

                                    Terlambat

                                </span>

                            `;

                        }


                        let aksi = '';


                        if (
                            transaksi.status ===
                            'Dipinjam'
                        ) {


                            aksi = `

                                <button

                                    type="button"

                                    class="btn btn-success btn-sm btn-kembali"

                                    data-id="${transaksi.id_transaksi}"

                                    data-judul="${escapeHtml(
                                        transaksi.judul_buku
                                    )}"

                                    title="Kembalikan Buku"

                                >

                                    <i class="bi bi-check-circle"></i>

                                </button>


                                <button

                                    type="button"

                                    class="btn btn-warning btn-sm btn-edit"

                                    data-id="${transaksi.id_transaksi}"

                                    data-jatuh-tempo="${transaksi.tanggal_jatuh_tempo}"

                                    title="Edit Jatuh Tempo"

                                >

                                    <i class="bi bi-pencil"></i>

                                </button>

                            `;

                        }


                        aksi += `

                            <button

                                type="button"

                                class="btn btn-danger btn-sm btn-delete"

                                data-id="${transaksi.id_transaksi}"

                                title="Hapus"

                            >

                                <i class="bi bi-trash"></i>

                            </button>

                        `;


                        html += `

                            <tr>

                                <td>

                                    ${index + 1}

                                </td>


                                <td>

                                    <strong>

                                        ${escapeHtml(
                                            transaksi.nama_mahasiswa
                                        )}

                                    </strong>

                                    <br>

                                    <small class="text-muted">

                                        NIM:
                                        ${escapeHtml(
                                            transaksi.nim
                                        )}

                                    </small>

                                </td>


                                <td>

                                    ${escapeHtml(
                                        transaksi.judul_buku
                                    )}

                                </td>


                                <td>

                                    ${formatTanggal(
                                        transaksi.tanggal_pinjam
                                    )}

                                </td>


                                <td>

                                    ${formatTanggal(
                                        transaksi.tanggal_jatuh_tempo
                                    )}

                                </td>


                                <td>

                                    ${
                                        transaksi.tanggal_kembali
                                        ? formatTanggal(
                                            transaksi.tanggal_kembali
                                        )
                                        : '-'
                                    }

                                </td>


                                <td>

                                    ${statusBadge}

                                </td>


                                <td>

                                    ${
                                        transaksi.denda > 0
                                        ? 'Rp ' +
                                          formatRupiah(
                                              transaksi.denda
                                          )
                                        : '-'
                                    }

                                </td>


                                <td>

                                    <div class="d-flex gap-1">

                                        ${aksi}

                                    </div>

                                </td>

                            </tr>

                        `;

                    }
                );


                if (
                    response.data.length ===
                    0
                ) {

                    html = `

                        <tr>

                            <td
                                colspan="9"
                                class="text-center"
                            >

                                Belum ada transaksi.

                            </td>

                        </tr>

                    `;

                }


                $('#dataTransaksi')
                    .html(
                        html
                    );


                /*
                |--------------------------------------------------------------------------
                | UPDATE STATISTIK
                |--------------------------------------------------------------------------
                */

                $('#totalTransaksi')
                    .text(
                        total
                    );


                $('#totalDipinjam')
                    .text(
                        dipinjam
                    );


                $('#totalDikembalikan')
                    .text(
                        dikembalikan
                    );


                $('#totalTerlambat')
                    .text(
                        terlambat
                    );

            },


        error:
            function (xhr) {


                console.log(
                    xhr.responseText
                );


                $('#dataTransaksi')
                    .html(`

                        <tr>

                            <td
                                colspan="9"
                                class="text-center text-danger"
                            >

                                Gagal mengambil data transaksi.

                            </td>

                        </tr>

                    `);

            }

    });

}


/*
|--------------------------------------------------------------------------
| LOAD MAHASISWA
|--------------------------------------------------------------------------
*/

function loadMahasiswa()
{

    $.ajax({

        url:
            '../controller/transaksiController.php',

        type:
            'GET',

        data: {

            cmd:
                'getMahasiswa'

        },

        dataType:
            'json',


        success:
            function (response) {


                if (
                    response.status !==
                    'success'
                ) {

                    return;

                }


                let html = `

                    <option value="">

                        -- Pilih Mahasiswa --

                    </option>

                `;


                response.data.forEach(
                    function (
                        mahasiswa
                    ) {


                        html += `

                            <option
                                value="${escapeHtml(
                                    mahasiswa.nim
                                )}"
                            >

                                ${escapeHtml(
                                    mahasiswa.nim
                                )}
                                -
                                ${escapeHtml(
                                    mahasiswa.nama_mahasiswa
                                )}

                            </option>

                        `;

                    }
                );


                $('#nim')
                    .html(
                        html
                    );

            }

    });

}


/*
|--------------------------------------------------------------------------
| LOAD BUKU
|--------------------------------------------------------------------------
*/

function loadBuku()
{

    $.ajax({

        url:
            '../controller/transaksiController.php',

        type:
            'GET',

        data: {

            cmd:
                'getBuku'

        },

        dataType:
            'json',


        success:
            function (response) {


                if (
                    response.status !==
                    'success'
                ) {

                    return;

                }


                let html = `

                    <option value="">

                        -- Pilih Buku --

                    </option>

                `;


                response.data.forEach(
                    function (
                        buku
                    ) {


                        html += `

                            <option
                                value="${buku.id_buku}"
                            >

                                ${escapeHtml(
                                    buku.judul_buku
                                )}

                                (Stok:
                                ${buku.stok})

                            </option>

                        `;

                    }
                );


                $('#id_buku')
                    .html(
                        html
                    );

            }

    });

}


/*
|--------------------------------------------------------------------------
| FORMAT TANGGAL
|--------------------------------------------------------------------------
*/

function formatTanggal(
    tanggal
)
{

    if (
        !tanggal
    ) {

        return '-';

    }


    const parts =
        tanggal.split('-');


    if (
        parts.length !== 3
    ) {

        return tanggal;

    }


    return (
        parts[2] +
        '-' +
        parts[1] +
        '-' +
        parts[0]
    );

}


/*
|--------------------------------------------------------------------------
| FORMAT RUPIAH
|--------------------------------------------------------------------------
*/

function formatRupiah(
    angka
)
{

    return Number(
        angka
    ).toLocaleString(
        'id-ID'
    );

}


/*
|--------------------------------------------------------------------------
| TANGGAL HARI INI
|--------------------------------------------------------------------------
*/

function getToday()
{

    const date =
        new Date();


    const year =
        date.getFullYear();


    const month =
        String(
            date.getMonth() + 1
        ).padStart(
            2,
            '0'
        );


    const day =
        String(
            date.getDate()
        ).padStart(
            2,
            '0'
        );


    return (
        year +
        '-' +
        month +
        '-' +
        day
    );

}


/*
|--------------------------------------------------------------------------
| ESCAPE HTML
|--------------------------------------------------------------------------
*/

function escapeHtml(
    text
)
{

    if (
        text === null ||
        text === undefined
    ) {

        return '';

    }


    return String(text)

        .replace(
            /&/g,
            '&amp;'
        )

        .replace(
            /</g,
            '&lt;'
        )

        .replace(
            />/g,
            '&gt;'
        )

        .replace(
            /"/g,
            '&quot;'
        )

        .replace(
            /'/g,
            '&#039;'
        );

}