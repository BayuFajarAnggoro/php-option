<script>
        const rowTemplate = $('#table-itenerary tbody tr:first-child')[0].outerHTML;

        function addRow() {
            $('#table-itenerary tbody').append(rowTemplate);
            orderNumber();
        }

        function orderNumber() {
            let no = 1;
            $('#table-itenerary tbody tr').each(function() {
                $(this).find('.no').text(no);
                no++;
            });
        }

        function removeRow(_this) {
            console.log($(_this).closest('tr'));
            if ($('#table-itenerary tbody tr').length < 1) {
                return;
            }
            $(_this).closest('tr').remove();
            orderNumber();
        }

        $('#HariKe').on('change', function() {
            let selectedOption = $(this).find('option:selected');
            let tanggal = selectedOption.data('tanggal');
            $('#Tanggal').val(tanggal);
            getItenerary(selectedOption.val());
        });

        $("#form-default").submit(function(e) {
            e.preventDefault();

            const encodedIDPaket = "{{ strtr(base64_encode($paket->IDPaket), '+/=', '._-') }}";
            const encodedIDTravel = "{{ strtr(base64_encode($paket->IDTravel), '+/=', '._-') }}";

            const url = `${baseURL}admin/Paket/simpan_itenerary/${encodedIDPaket}/${encodedIDTravel}`;
            const formData = new FormData(this);

            $.ajax({
                url: url,
                type: 'POST',
                processData: false,
                contentType: false,
                data: formData,
                success: function(res) {
                    res = typeof res === 'string' ? JSON.parse(res) : res;

                    if (res.status) {
                        window.location.href = res.redirect;
                        toast('success', res.message);
                    } else {
                        toast('error', res.message);
                    }
                },
                error: function() {
                    toast('error', 'Sistem Error');
                }
            });
        });

        function getItenerary(hariKe) {
            const encodedIDPaket = "{{ strtr(base64_encode($paket->IDPaket), '+/=', '._-') }}";
            const encodedIDTravel = "{{ strtr(base64_encode($paket->IDTravel), '+/=', '._-') }}";

            const url = `${baseURL}admin/Paket/get_itenerary_hari/${encodedIDPaket}/${encodedIDTravel}/${hariKe}`;

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    $('#table-itenerary tbody').html('');

                    if (res.status) {
                        res.data.forEach(el => {
                            let draw = `
                            <tr>
                                <td class="text-center"><span class="no">1</span></td>
                                <td>
                                    <input type="time" name="TglMulai[]" class="form-control" value="${el.TglMulai}" required>
                                </td>
                                <td>
                                    <input type="time" name="TglSelesai[]" class="form-control" value="${el.TglSelesai}" required>
                                </td>
                                <td>
                                    <input type="text" name="Agenda[]" class="form-control" value="${el.Agenda}" required>
                                </td>
                                <td>
                                    <input type="text" name="Lokasi[]" class="form-control" value="${el.Lokasi}" required>
                                </td>
                                <td style="width:10%">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                            $('#table-itenerary tbody').append(draw);
                        });
                        orderNumber();
                    } else {
                        addRow();
                    }
                },
                error: function() {
                    toast('error', 'Sistem Error');
                }
            });
        }
    </script>
