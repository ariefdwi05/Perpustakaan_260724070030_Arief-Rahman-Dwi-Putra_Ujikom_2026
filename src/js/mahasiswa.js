$(document).ready(function () {


    /*
    |--------------------------------------------------------------------------
    | URL CONTROLLER
    |--------------------------------------------------------------------------
    */

    const controller =
        '../Controller/mahasiswaController.php';


    /*
    |--------------------------------------------------------------------------
    | LOAD DATA
    |--------------------------------------------------------------------------
    */

    loadDataMahasiswa();


    /*
    |--------------------------------------------------------------------------
    | LOAD DATA MAHASISWA
    |--------------------------------------------------------------------------
    */

    function loadDataMahasiswa() {


        $.ajax({

            url: controller,

            type: 'GET',

            dataType: 'json',

            data: {

                cmd: 'getMahasiswa'

            },


            success: function (response) {


                if (
                    response.status !==
                    'success'
                ) {

                    alert(

                        response.message

                    );

                    return;

                }


                let html = '';

                let no = 1;


                if (

                    !response.data ||

                    response.data.length === 0

                ) {


                    html = `

                        <tr>

                            <td
                                colspan="6"
                                class="text-center py-4"
                            >

                                Belum ada data mahasiswa.

                            </td>

                        </tr>

                    `;


                } else {


                    $.each(

                        response.data,

                        function (

                            index,

                            item

                        ) {


                            html += `

                                <tr>

                                    <td>

                                        ${no++}

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            item.nim
                                        )}

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            item.nama_mahasiswa
                                        )}

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            item.jurusan
                                        )}

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            item.no_hp ||
                                            '-'
                                        )}

                                    </td>


                                    <td>


                                        <button

                                            type="button"

                                            class="
                                                btn
                                                btn-warning
                                                btn-sm
                                                btn-edit
                                            "

                                            data-nim="${escapeHtml(
                                                item.nim
                                            )}"

                                        >

                                            <i
                                                class="
                                                    bi
                                                    bi-pencil
                                                "
                                            ></i>

                                            Edit

                                        </button>


                                        <button

                                            type="button"

                                            class="
                                                btn
                                                btn-danger
                                                btn-sm
                                                btn-delete
                                            "

                                            data-nim="${escapeHtml(
                                                item.nim
                                            )}"

                                            data-nama="${escapeHtml(
                                                item.nama_mahasiswa
                                            )}"

                                        >

                                            <i
                                                class="
                                                    bi
                                                    bi-trash
                                                "
                                            ></i>

                                            Hapus

                                        </button>


                                    </td>


                                </tr>

                            `;

                        }

                    );

                }


                $('#tableMahasiswa tbody')

                    .html(html);

            },


            error: function (xhr) {


                console.error(

                    xhr.responseText

                );


                alert(

                    'Gagal mengambil data mahasiswa.'

                );

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | TAMBAH MAHASISWA
    |--------------------------------------------------------------------------
    */

    $('#btnTambah').on(

        'click',

        function () {


            resetForm();


            $('#modalTitle').text(

                'Tambah Mahasiswa'

            );


            $('#modalMahasiswa').modal(

                'show'

            );

        }

    );


    /*
    |--------------------------------------------------------------------------
    | SIMPAN / UPDATE
    |--------------------------------------------------------------------------
    */

    $('#formMahasiswa').on(

        'submit',

        function (e) {


            e.preventDefault();


            let nimLama =

                $('#nim_lama').val();


            let cmd =

                nimLama === ''

                    ? 'saveMahasiswa'

                    : 'updateMahasiswa';


            let formData =

                $(this).serialize();


            formData +=

                '&cmd=' + cmd;


            $.ajax({

                url: controller,

                type: 'POST',

                data: formData,

                dataType: 'json',


                beforeSend: function () {


                    $('#btnSimpan')

                        .prop(

                            'disabled',

                            true

                        );


                    $('#btnSimpan')

                        .html(

                            '<span class="spinner-border spinner-border-sm"></span> Menyimpan...'

                        );

                },


                success: function (

                    response

                ) {


                    if (

                        response.status ===

                        'success'

                    ) {


                        alert(

                            response.message

                        );


                        $('#modalMahasiswa')

                            .modal(

                                'hide'

                            );


                        resetForm();


                        loadDataMahasiswa();


                    } else {


                        alert(

                            response.message

                        );

                    }

                },


                error: function (

                    xhr

                ) {


                    console.error(

                        xhr.responseText

                    );


                    alert(

                        'Terjadi kesalahan server.'

                    );

                },


                complete: function () {


                    $('#btnSimpan')

                        .prop(

                            'disabled',

                            false

                        );


                    $('#btnSimpan')

                        .html(

                            '<i class="bi bi-save"></i> Simpan'

                        );

                }

            });

        }

    );


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    $(document).on(

        'click',

        '.btn-edit',

        function () {


            let nim =

                $(this).data(

                    'nim'

                );


            $.ajax({

                url: controller,

                type: 'POST',

                dataType: 'json',

                data: {

                    cmd:
                        'getMahasiswaByNim',

                    nim:
                        nim

                },


                success: function (

                    response

                ) {


                    if (

                        response.status !==

                        'success'

                    ) {


                        alert(

                            response.message

                        );


                        return;

                    }


                    let data =

                        response.data;


                    $('#modalTitle').text(

                        'Edit Mahasiswa'

                    );


                    $('#nim_lama').val(

                        data.nim

                    );


                    $('#nim').val(

                        data.nim

                    );


                    $('#nama_mahasiswa').val(

                        data.nama_mahasiswa

                    );


                    $('#jurusan').val(

                        data.jurusan

                    );


                    $('#no_hp').val(

                        data.no_hp

                    );


                    $('#alamat').val(

                        data.alamat

                    );


                    $('#modalMahasiswa')

                        .modal(

                            'show'

                        );

                }

            });

        }

    );


    /*
    |--------------------------------------------------------------------------
    | HAPUS
    |--------------------------------------------------------------------------
    */

    $(document).on(

        'click',

        '.btn-delete',

        function () {


            let nim =

                $(this).data(

                    'nim'

                );


            let nama =

                $(this).data(

                    'nama'

                );


            let konfirmasi = confirm(

                'Apakah kamu yakin ingin menghapus mahasiswa "' +

                nama +

                '"?'

            );


            if (!konfirmasi) {

                return;

            }


            $.ajax({

                url: controller,

                type: 'POST',

                dataType: 'json',

                data: {

                    cmd:
                        'deleteMahasiswa',

                    nim:
                        nim

                },


                success: function (

                    response

                ) {


                    if (

                        response.status ===

                        'success'

                    ) {


                        alert(

                            response.message

                        );


                        loadDataMahasiswa();


                    } else {


                        alert(

                            response.message

                        );

                    }

                }

            });

        }

    );


    /*
    |--------------------------------------------------------------------------
    | RESET FORM
    |--------------------------------------------------------------------------
    */

    function resetForm() {


        $('#formMahasiswa')[0].reset();


        $('#nim_lama').val('');


        $('#modalTitle').text(

            'Tambah Mahasiswa'

        );


        $('#nim').prop(

            'readonly',

            false

        );

    }


    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(text) {


        if (

            text === null ||

            text === undefined

        ) {

            return '';

        }


        return $('<div>')

            .text(text)

            .html();

    }

});