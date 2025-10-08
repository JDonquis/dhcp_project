@extends('admin.layout.dashboard')

@section('title', 'Dashboard')

@section('content')
    <div class="content-header d-flex align-items-center">
        <h1 class="text-azul">Departamentos</h1>
        <div class="ms-auto pe-5">
            <a href="{{ route('departments.create') }}" class="btn btn-primary">
                Nuevo departamento
            </a>
        </div>
    </div>

    <div class="container-fluid px-4">
        <div class="table-card">
            <div class="table-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Listado de Departamentos</h5>
                <div class="table-controls">
                    <input type="text" id="searchInput" placeholder="Buscar..." class="form-control form-control-sm">
                    <select id="rowsPerPage" class="form-select form-select-sm">
                        <option value="10">10 por página</option>
                        <option value="25">25 por página</option>
                        <option value="50">50 por página</option>
                        <option value="100">100 por página</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-header">
                        <tr>
                            <th class="text-center sortable" data-sort="id">ID <span class="sort-icon">↕</span></th>
                            <th class="sortable" data-sort="name">Nombre <span class="sort-icon">↕</span></th>
                            <th>Rango IP Inicial</th>
                            <th>Rango IP Final</th>
                            <th>Grupos</th>
                            <th class="text-center">Nro Hosts</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="departmentsTableBody" class="table-body">
                        <!-- Datos cargados via JavaScript vanilla -->
                    </tbody>
                </table>
            </div>
            <div class="table-footer d-flex justify-content-between align-items-center p-3">
                <div class="table-info" id="tableInfo">Mostrando 0 de 0 registros</div>
                <nav>
                    <ul class="pagination mb-0" id="pagination">
                        <!-- Paginación generada por JavaScript -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Modal de confirmación para eliminar -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmar eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Estás seguro de que deseas eliminar este departamento? Esta acción no se puede deshacer.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Eliminar</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Variables globales
            let currentPage = 1;
            let rowsPerPage = 10;
            let totalRows = 0;
            let currentData = [];
            let sortField = 'id';
            let sortDirection = 'desc';
            let searchTerm = '';
            let deleteId = null;

            // Elementos del DOM
            const tableBody = document.getElementById('departmentsTableBody');
            const pagination = document.getElementById('pagination');
            const tableInfo = document.getElementById('tableInfo');
            const searchInput = document.getElementById('searchInput');
            const rowsPerPageSelect = document.getElementById('rowsPerPage');
            const sortableHeaders = document.querySelectorAll('.sortable');
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const confirmDeleteBtn = document.getElementById('confirmDelete');

            // Inicializar
            fetchData();
            setupEventListeners();

            function setupEventListeners() {
                // Búsqueda
                searchInput.addEventListener('input', debounce(function(e) {
                    searchTerm = e.target.value;
                    currentPage = 1;
                    fetchData();
                }, 300));

                // Cambiar número de filas por página
                rowsPerPageSelect.addEventListener('change', function(e) {
                    rowsPerPage = parseInt(e.target.value);
                    currentPage = 1;
                    fetchData();
                });

                // Ordenar por columnas
                sortableHeaders.forEach(header => {
                    header.addEventListener('click', function() {
                        const field = this.dataset.sort;

                        if (sortField === field) {
                            sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
                        } else {
                            sortField = field;
                            sortDirection = 'asc';
                        }

                        // Actualizar iconos de ordenación
                        sortableHeaders.forEach(h => {
                            h.querySelector('.sort-icon').textContent = '↕';
                        });

                        this.querySelector('.sort-icon').textContent = sortDirection === 'asc' ?
                            '↑' : '↓';

                        fetchData();
                    });
                });

                // Confirmar eliminación
                confirmDeleteBtn.addEventListener('click', function() {
                    if (deleteId) {
                        deleteDepartment(deleteId);
                    }
                });
            }

            function fetchData() {


                // Mostrar loader
                tableBody.innerHTML =
                    '<tr><td colspan="7" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>';

                // Construir URL con parámetros
                const params = new URLSearchParams({
                    page: currentPage,
                    per_page: rowsPerPage,
                    sort: sortField,
                    direction: sortDirection,
                    search: searchTerm
                });

                fetch(`{{ route('departments.data') }}?${params}`)
                    .then(response => {
                        return response.json();
                    })
                    .then(data => {
                        currentData = data.data;
                        totalRows = data.total;
                        renderTable();
                        renderPagination();
                        updateTableInfo();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        tableBody.innerHTML =
                            '<tr><td colspan="7" class="text-center text-danger py-4">Error al cargar los datos</td></tr>';
                    });
            }

            function renderTable() {
                if (currentData.length === 0) {
                    tableBody.innerHTML =
                        '<tr><td colspan="7" class="text-center py-4">No se encontraron registros</td></tr>';
                    return;
                }

                let html = '';
                currentData.forEach(department => {
                    html += `
                <tr>
                    <td class="text-center">${department.id}</td>
                    <td><span class="fw-semibold">${department.name}</span></td>
                    <td>${department.ip_range_start || '-'}</td>
                    <td>${department.ip_range_end || '-'}</td>
                    <td>${renderGroupsBadges(department.groups)}</td>
                    <td class="text-center">${renderHostsCountBadge(department.hosts_count)}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="/admin/departamentos/editar/${department.id}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${department.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
                });

                tableBody.innerHTML = html;

                // Agregar event listeners a los botones de eliminar
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        deleteId = this.dataset.id;
                        deleteModal.show();
                    });
                });
            }

            function renderGroupsBadges(groups) {
                if (!groups || groups.length === 0) return 'Sin Grupo';

                return groups.map(groupName => {
                    return `
                <span class="badge rounded-pill me-1 mb-1 fw-normal fs-6"
                    style="background-color: #f8f9fa; color: #495057; border: 1px solid #dee2e6;">
                    ${groupName}
                </span>
            `;
                }).join('');
            }

            function renderHostsCountBadge(count) {
                return `<span class="badge bg-primary rounded-pill">${count}</span>`;
            }

            function renderPagination() {
                const totalPages = Math.ceil(totalRows / rowsPerPage);

                if (totalPages <= 1) {
                    pagination.innerHTML = '';
                    return;
                }

                let html = '';

                // Botón anterior
                html += `
            <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${currentPage - 1}">Anterior</a>
            </li>
        `;

                // Páginas
                const startPage = Math.max(1, currentPage - 2);
                const endPage = Math.min(totalPages, startPage + 4);

                for (let i = startPage; i <= endPage; i++) {
                    html += `
                <li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `;
                }

                // Botón siguiente
                html += `
            <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${currentPage + 1}">Siguiente</a>
            </li>
        `;

                pagination.innerHTML = html;

                // Agregar event listeners a los enlaces de paginación
                pagination.querySelectorAll('.page-link').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const page = parseInt(this.dataset.page);
                        if (page !== currentPage) {
                            currentPage = page;
                            fetchData();
                        }
                    });
                });
            }

            function updateTableInfo() {
                const start = (currentPage - 1) * rowsPerPage + 1;
                const end = Math.min(currentPage * rowsPerPage, totalRows);

                tableInfo.textContent = `Mostrando ${start} a ${end} de ${totalRows} registros`;
            }

            function deleteDepartment(id) {
                fetch(`/admin/departamentos/editar/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content'),
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => {
                        // Primero verifica si la respuesta es exitosa
                        if (!response.ok) {
                            throw new Error('Error en la respuesta del servidor');
                        }
                        // Luego convierte la respuesta a JSON
                        return response.json();
                    })
                    .then(data => {

                        console.log(data)

                        if (data.success) {
                            showToast('success', data.message || 'Departamento eliminado correctamente');
                            deleteModal.hide();
                            fetchData(); // Recargar datos
                        } else {
                            console.log('esta entrando aca');
                            showToast('error', data.message || 'Error al eliminar el departamento');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('error', 'Error al eliminar el departamento');
                    });
            }

            // Utilidad para debounce (evitar múltiples llamadas en búsqueda)
            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Función para mostrar notificaciones toast
            function showToast(icon, message) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });

                Toast.fire({
                    icon: icon,
                    title: message
                });
            }
        });
    </script>

    <style>
        .table-controls {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .sortable {
            cursor: pointer;
            user-select: none;
        }

        .sort-icon {
            font-size: 12px;
            margin-left: 4px;
        }

        .pagination {
            margin-bottom: 0;
        }

        #searchInput {
            width: 200px;
        }
    </style>
@endsection
