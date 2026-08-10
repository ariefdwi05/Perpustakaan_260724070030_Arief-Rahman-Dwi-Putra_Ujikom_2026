$(document).ready(function () {

    const controller =
        '../controller/bukuController.php';


    /*
    |--------------------------------------------------------------------------
    | MODAL
    |--------------------------------------------------------------------------
    */

    const modalElement =
        document.getElementById('modalBuku');


    const modal =
        new bootstrap.Modal(
            modalElement
        );


    /*
    |--------------------------------------------------------------------------
    | LOAD DATA AWAL
    |--------------------------------------------------------------------------
    */

    loadDataBuku();


    /*
    |--------------------------------------------------------------------------
    | TAMBAH BUKU
    |--------------------------------------------------------------------------
    */

    $('#btnTambah').click(function () {

        resetForm();

        $('#modalTitle').text(
            'Tambah Buku'
        );

        modal.show();

    });


    /*
    |--------------------------------------------------------------------------
    | SIMPAN / UPDATE
    |--------------------------------------------------------------------------
    */

    $('#formBuku').submit(function (e) {

        e.preventDefault();


        const id =
            $('#id_buku').val();


        const command =
            id === ''
                ? 'saveBuku'
                : 'updateBuku';


        const formData =
            new FormData(this);


        formData.append(
            'cmd',
            command
        );


        $('#btnSimpan')
            .prop('disabled', true)
            .html(
                '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...'
            );


        $.ajax({

            url: controller,

            type: 'POST',

            data: formData,

            processData: false,

            contentType: false,

            dataType: 'json',


            success: function (response) {

                if (
                    response.status ===
                    'success'
                ) {

                    Swal.fire({

                        icon: 'success',

                        title: 'Berhasil',

                        text:
                            response.message,

                        timer: 1500,

                        showConfirmButton:
                            false

                    });


                    modal.hide();


                    resetForm();


                    loadDataBuku();

                } else {

                    Swal.fire({

                        icon: 'error',

                        title: 'Gagal',

                        text:
                            response.message

                    });

                }

            },


            error: function (xhr) {

                console.log(
                    xhr.responseText
                );


                Swal.fire({

                    icon: 'error',

                    title: 'Error',

                    text:
                        'Terjadi kesalahan pada server.'

                });

            },


            complete: function () {

                $('#btnSimpan')
                    .prop(
                        'disabled',
                        false
                    )
                    .html(
                        '<i class="bi bi-save me-1"></i> Simpan'
                    );

            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | EDIT BUKU
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '.btn-edit',
        function () {

            const id =
                $(this).data('id');


            $.ajax({

                url: controller,

                type: 'GET',

                data: {

                    cmd:
                        'getBukuById',

                    id_buku:
                        id

                },

                dataType: 'json',


                success: function (response) {

                    if (
                        response.status ===
                        'success'
                    ) {

                        const data =
                            response.data;


                        $('#id_buku').val(
                            data.id_buku
                        );


                        $('#judul_buku').val(
                            data.judul_buku
                        );


                        $('#penulis').val(
                            data.penulis
                        );


                        $('#penerbit').val(
                            data.penerbit
                        );


                        $('#tahun_terbit').val(
                            data.tahun_terbit
                        );


                        $('#kategori').val(
                            data.kategori
                        );


                        $('#stok').val(
                            data.stok
                        );


                        $('#modalTitle').text(
                            'Edit Buku'
                        );


                        modal.show();

                    } else {

                        Swal.fire({

                            icon: 'error',

                            title: 'Gagal',

                            text:
                                response.message

                        });

                    }

                },


                error: function (xhr) {

                    console.log(
                        xhr.responseText
                    );

                }

            });

        }
    );


    /*
    |--------------------------------------------------------------------------
    | HAPUS BUKU
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '.btn-delete',
        function () {

            const id =
                $(this).data('id');


            const judul =
                $(this).data('judul');


            Swal.fire({

                title:
                    'Hapus Data Buku?',

                text:
                    'Buku "' +
                    judul +
                    '" akan dihapus.',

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
                                'deleteBuku',

                            id_buku:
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


                                    loadDataBuku();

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
                            function (
                                xhr
                            ) {

                                console.log(
                                    xhr.responseText
                                );

                            }

                    });

                }

            });

        }
    );

});


/*
|--------------------------------------------------------------------------
| LOAD DATA BUKU
|--------------------------------------------------------------------------
*/

function loadDataBuku()
{

    $.ajax({

        url:
            '../controller/bukuController.php',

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

                let html = '';


                if (
                    response.status !==
                    'success'
                ) {

                    html = `

                        <tr>

                            <td
                                colspan="8"
                                class="text-center text-danger"
                            >

                                ${response.message}

                            </td>

                        </tr>

                    `;

                    $('#dataBuku').html(
                        html
                    );

                    return;

                }


                if (
                    response.data.length ===
                    0
                ) {

                    html = `

                        <tr>

                            <td
                                colspan="8"
                                class="text-center"
                            >

                                Belum ada data buku.

                            </td>

                        </tr>

                    `;

                } else {


                    $.each(

                        response.data,

                        function (
                            index,
                            buku
                        ) {

                            html += `

                                <tr>

                                    <td>
                                        ${index + 1}
                                    </td>

                                    <td>

                                        <strong>

                                            ${escapeHtml(
                                                buku.judul_buku
                                            )}

                                        </strong>

                                    </td>

                                    <td>
                                        ${escapeHtml(
                                            buku.penulis
                                        )}
                                    </td>

                                    <td>
                                        ${escapeHtml(
                                            buku.penerbit
                                        )}
                                    </td>

                                    <td>
                                        ${buku.tahun_terbit}
                                    </td>

                                    <td>

                                        <span class="badge text-bg-info">

                                            ${escapeHtml(
                                                buku.kategori
                                            )}

                                        </span>

                                    </td>

                                    <td>

                                        <span class="badge text-bg-success">

                                            ${buku.stok}

                                        </span>

                                    </td>

                                    <td>

                                        <button
                                            type="button"
                                            class="btn btn-warning btn-sm btn-edit"
                                            data-id="${buku.id_buku}"
                                            title="Edit"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </button>


                                        <button
                                            type="button"
                                            class="btn btn-danger btn-sm btn-delete"
                                            data-id="${buku.id_buku}"
                                            data-judul="${escapeHtml(
                                                buku.judul_buku
                                            )}"
                                            title="Hapus"
                                        >

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </td>

                                </tr>

                            `;

                        }

                    );

                }


                $('#dataBuku').html(
                    html
                );

            },


        error:
            function (xhr) {

                console.log(
                    xhr.responseText
                );


                $('#dataBuku').html(`

                    <tr>

                        <td
                            colspan="8"
                            class="text-center text-danger"
                        >

                            Gagal mengambil data buku.

                        </td>

                    </tr>

                `);

            }

    });

}


/*
|--------------------------------------------------------------------------
| RESET FORM
|--------------------------------------------------------------------------
*/

function resetForm()
{

    $('#formBuku')[0].reset();


    $('#id_buku').val(
        ''
    );


    $('#stok').val(
        0
    );


    $('#modalTitle').text(
        'Tambah Buku'
    );

}


/*
|--------------------------------------------------------------------------
| ESCAPE HTML
|--------------------------------------------------------------------------
*/

function escapeHtml(text)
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