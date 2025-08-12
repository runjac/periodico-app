
        $(document).ready(function() {
            function fetchDiaryExpenses(url = "{{ route('ReportDiary.content') }}") {
                let perPage = $('#datatable-length').val();
                let search = $('#search-input').val();
                let motion = $('#motion').val();
                let receipt_type = $('#receipt_type').val();
                let payment_type = $('#payment_type').val();

                $.ajax({
                    url: url,
                    data: {
                        per_page: perPage,
                        search: search,
                        motion: motion,
                        receipt_type: receipt_type,
                        payment_type: payment_type
                    },
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        renderDiaryExpenses(response.expenses);
                        renderDiaryPagination(response.expenses);
                    }
                });
            }

            $('#datatable-length, #motion, #receipt_type, #payment_type').on('change', function() {
                fetchDiaryExpenses();
            });
            $('#search-input').on('input', function() {
                fetchDiaryExpenses();
            });

            $(document).on('click', '.pagination-link', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                fetchDiaryExpenses(url);
            });

            function renderDiaryExpenses(expenses) {
                let html = `
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Recibo</th>
                        <th>Concepto</th>
                        <th>Ingreso</th>
                        <th>Egreso</th>
                        <th>Pago</th>
                        <th>Ver</th>
                    </tr>
                </thead>
                <tbody>
        `;

                (expenses.data || expenses).forEach(function(expense) {
                    html += `<tr>
                <td>
                    <span class="">${expense.receipts?.receipt_type ?? ''}</span>
                    <span class="badge rounded-pill bg-info text-white">
                        #${expense.receipts?.number ?? ''}
                    </span>
                </td>
                <td>${expense.description ?? ''}</td>`;

                    // Ingreso y Egreso
                    if (expense.motion === 'Ingreso') {
                        html +=
                            `<td class="text-danger ">${expense.receipts?.total ?? ''} <i class="mdi mdi-arrow-down"></i></td>`;
                        html += `<td></td>`;
                    } else if (expense.motion === 'Egreso') {
                        html += `<td></td>`;
                        html +=
                            `<td class="text-info ">${expense.receipts?.total ?? ''} <i class="mdi mdi-arrow-up"></i></td>`;
                    } else {
                        html += `<td></td><td></td>`;
                    }

                    // Pago
                    let pago = expense.receipts?.payment_type ?? '';
                    let badgeClass = 'badge-secondary';
                    if (pago === 'Efectivo') badgeClass = 'badge-danger';
                    else if (pago === 'Tarjeta') badgeClass = 'badge-primary';
                    else if (pago === 'Yape') badgeClass = 'badge-success';
                    else if (pago === 'Plin') badgeClass = 'badge-warning';

                    html += `<td><label class="badge ${badgeClass}">${pago}</label></td>`;

                    // Ver
                    html += `<td><i class="mdi mdi-eye"></i></td>`;

                    html += `</tr>`;
                });

                html += `</tbody></table>`;
                $('#expenses-list').html(html);
            }

            function renderDiaryPagination(expenses) {
                let html = '';
                if (expenses.from !== undefined && expenses.to !== undefined && expenses.total !== undefined) {
                    html += `<div class="mb-2 ms-2 small text-muted">
                Mostrando ${expenses.from} a ${expenses.to} de ${expenses.total} resultados
            </div>`;
                }
                if (expenses.links) {
                    html += `<ul class="pagination justify-content-end">`;
                    expenses.links.forEach(function(link) {
                        if (link.url) {
                            html += `<li class="page-item${link.active ? ' active' : ''}">
                        <a class="page-link pagination-link" href="${link.url}">${link.label}</a>
                    </li>`;
                        } else {
                            html +=
                                `<li class="page-item disabled"><span class="page-link">${link.label}</span></li>`;
                        }
                    });
                    html += `</ul>`;
                }
                $('#pagination-container').html(html);
            }

            // fetchDiaryExpenses(); // Descomenta si quieres cargar por AJAX al inicio
        });
  