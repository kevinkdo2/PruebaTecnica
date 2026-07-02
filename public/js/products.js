$(document).ready(function() {
    // Configurar el Token CSRF para todas las peticiones AJAX de forma automática
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let deleteProductId = null; // Guarda el ID del producto que se va a eliminar

    // === FUNCIONES DE MODALES ===
    
    // Modal de Formulario (Crear/Editar)
    function openFormModal(title) {
        $('#modalTitle').text(title);
        $('.error-msg').addClass('hidden').text(''); // Limpiar errores previos
        $('#productModal').removeClass('hidden').addClass('flex');
    }

    function closeFormModal() {
        $('#productModal').removeClass('flex').addClass('hidden');
        $('#productForm')[0].reset();
        $('#productId').val('');
    }

    // Modal de Confirmación de Eliminación
    function openDeleteModal(id) {
        deleteProductId = id;
        $('#deleteModal').removeClass('hidden').addClass('flex');
    }

    function closeDeleteModal() {
        deleteProductId = null;
        $('#deleteModal').removeClass('flex').addClass('hidden');
    }

    // Mostrar alertas dinámicas de éxito
    function showSuccessAlert(message) {
        $('#alertMessage').text(message);
        $('#alertSuccess').removeClass('hidden');
        setTimeout(function() {
            $('#alertSuccess').addClass('hidden');
        }, 4000);
    }

    // Actualizar dinámicamente los KPIs de la UI
    function updateKPIs(action, stockValue, oldStockValue = null) {
        let totalCount = parseInt($('#kpiTotalProducts').text());
        let lowStockCount = parseInt($('#kpiLowStock').text());

        if (action === 'create') {
            $('#kpiTotalProducts').text(totalCount + 1);
            if (parseInt(stockValue) <= 10) {
                $('#kpiLowStock').text(lowStockCount + 1);
            }
        } else if (action === 'delete') {
            $('#kpiTotalProducts').text(Math.max(0, totalCount - 1));
            if (parseInt(stockValue) <= 10) {
                $('#kpiLowStock').text(Math.max(0, lowStockCount - 1));
            }
        } else if (action === 'update') {
            if (oldStockValue !== null) {
                let wasLow = parseInt(oldStockValue) <= 10;
                let isLow = parseInt(stockValue) <= 10;
                
                if (wasLow && !isLow) {
                    $('#kpiLowStock').text(Math.max(0, lowStockCount - 1));
                } else if (!wasLow && isLow) {
                    $('#kpiLowStock').text(lowStockCount + 1);
                }
            }
        }
    }

    // === EVENTOS DE CLICK ===

    // Abrir modal de creación
    $('#btnCreateProduct').click(function() {
        openFormModal('Crear Nuevo Producto');
    });

    // Cerrar modal de formulario
    $('#btnCloseModal, #btnCancel').click(function() {
        closeFormModal();
    });

    // Cerrar modal de eliminación
    $('#btnCloseDeleteModal, #btnCancelDelete').click(function() {
        closeDeleteModal();
    });

    // GUARDAR O ACTUALIZAR PRODUCTO (Form Submit por AJAX)
    $('#productForm').submit(function(e) {
        e.preventDefault();
        $('.error-msg').addClass('hidden').text(''); // Reset de mensajes de error

        let id = $('#productId').val();
        let url = id ? `/products/${id}` : '/products';
        let method = id ? 'PUT' : 'POST';

        // Si es edición, capturamos el stock anterior para actualizar el KPI de Stock Bajo
        let oldStock = id ? parseInt($(`#productRow-${id}`).find('.product-stock span').text()) : null;

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),
            dataType: '----',
            success: function(response) {
                if(response.success) {
                    closeFormModal();
                    showSuccessAlert(response.message);

                    let product = response.product;
                    let stockBadge = '';

                    // Diseño de Insignias (Badges) de Stock dinámicos según el volumen
                    if (product.stock > 10) {
                        stockBadge = `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">${product.stock} un. (En Stock)</span>`;
                    } else if (product.stock > 0) {
                        stockBadge = `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">${product.stock} un. (Bajo Stock)</span>`;
                    } else {
                        stockBadge = `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-800 border border-rose-200">Agotado</span>`;
                    }

                    let newRow = `
                        <tr id="productRow-${product.id}" class="hover:bg-slate-50 transition duration-150">
                            <td class="py-4 px-6 font-mono text-slate-400">#${product.id}</td>
                            <td class="py-4 px-6 font-semibold text-slate-900 product-name">${product.name}</td>
                            <td class="py-4 px-6 product-sku font-mono text-slate-500">${product.sku}</td>
                            <td class="py-4 px-6">
                                <span class="bg-slate-100 border border-slate-200 text-slate-600 px-2.5 py-1 rounded text-xs font-semibold product-category">
                                    ${product.category.name}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-bold text-slate-800 product-price">$${parseFloat(product.price).toFixed(2)}</td>
                            <td class="py-4 px-6 product-stock">${stockBadge}</td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex justify-center space-x-2">
                                    <button class="btnEdit bg-indigo-50 hover:bg-indigo-100 text-indigo-600 font-bold py-1.5 px-3 rounded-lg text-xs transition duration-150" data-id="${product.id}">Editar</button>
                                    <button class="btnDelete bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold py-1.5 px-3 rounded-lg text-xs transition duration-150" data-id="${product.id}">Eliminar</button>
                                </div>
                            </td>
                        </tr>
                    `;

                    if(id) {
                        $(`#productRow-${id}`).replaceWith(newRow);
                        updateKPIs('update', product.stock, oldStock);
                    } else {
                        $('#emptyRow').remove();
                        $('#productsTableBody').append(newRow);
                        updateKPIs('create', product.stock);
                    }
                }
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, val) {
                        $(`#error-${key}`).text(val[0]).removeClass('hidden');
                    });
                } else {
                    alert('Ocurrió un error inesperado en el servidor.');
                }
            }
        });
    });

    // BOTÓN EDITAR: Carga los datos por AJAX y rellena la modal
    $(document).on('click', '.btnEdit', function() {
        let id = $(this).data('id');
        $.get(`/products/${id}/edit`, function(product) {
            $('#productId').val(product.id);
            $('#name').val(product.name);
            $('#sku').val(product.sku);
            $('#category_id').val(product.category_id);
            $('#price').val(product.price);
            $('#stock').val(product.stock);

            openFormModal('Editar Producto');
        }).fail(function() {
            alert('No se pudieron cargar los datos del producto.');
        });
    });

    // BOTÓN ELIMINAR: Abre la modal de confirmación
    $(document).on('click', '.btnDelete', function() {
        let id = $(this).data('id');
        openDeleteModal(id);
    });

    // CONFIRMAR ELIMINACIÓN (Dentro de la modal de confirmación)
    $('#btnConfirmDelete').click(function() {
        if (!deleteProductId) return;

        // Capturamos el stock del producto a eliminar para los KPIs
        let stockText = $(`#productRow-${deleteProductId}`).find('.product-stock span').text();
        let stockVal = stockText.includes('Agotado') ? 0 : parseInt(stockText);

        $.ajax({
            url: `/products/${deleteProductId}`,
            type: 'DELETE',
            success: function(response) {
                if(response.success) {
                    let id = deleteProductId;
                    closeDeleteModal();
                    
                    $(`#productRow-${id}`).fadeOut(300, function() {
                        $(this).remove();
                        updateKPIs('delete', stockVal);
                        
                        if($('#productsTableBody tr').length === 0) {
                            $('#productsTableBody').append(`
                                <tr id="emptyRow">
                                    <td colspan="7" class="py-12 text-center text-slate-400">
                                        <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                        No hay productos registrados en el inventario.
                                    </td>
                                </tr>
                            `);
                        }
                    });
                    showSuccessAlert(response.message);
                }
            },
            error: function() {
                closeDeleteModal();
                alert('No se pudo eliminar el producto.');
            }
        });
    });
});
