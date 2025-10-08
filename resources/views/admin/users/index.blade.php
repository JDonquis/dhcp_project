@extends('admin.layout.dashboard')

@section('title', 'Usuarios')

@section('content')
    <div class="content-header d-flex align-items-center">
        <h1 class="text-azul">Usuarios</h1>
        <div class="ms-auto pe-5">
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                Nuevo Usuario
            </a>
        </div>
    </div>

    <div class="container-fluid px-4">
        <div class="table-card">
            <div class="table-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Listado de Usuarios</h5>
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
                            <th class="sortable" data-sort="username">Username <span class="sort-icon">↕</span></th>
                            <th class="sortable" data-sort="created_at">Fecha Creación <span class="sort-icon">↕</span></th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody" class="table-body">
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
                    ¿Estás seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer.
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
            let sortField = 'created_at';
            let sortDirection = 'desc';
            let searchTerm = '';
            let deleteId = null;

            // Elementos del DOM
            const tableBody = document.getElementById('usersTableBody');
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
                        deleteUser(deleteId);
                    }
                });
            }

            function fetchData() {
                // Mostrar loader
                tableBody.innerHTML =
                    '<tr><td colspan="5" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>';

                // Construir URL con parámetros
                const params = new URLSearchParams({
                    page: currentPage,
                    per_page: rowsPerPage,
                    sort: sortField,
                    direction: sortDirection,
                    search: searchTerm
                });

                fetch(`{{ route('users.data') }}?${params}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error en la respuesta del servidor');
                        }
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
                            '<tr><td colspan="5" class="text-center text-danger py-4">Error al cargar los datos</td></tr>';
                    });
            }

            function renderTable() {
                if (currentData.length === 0) {
                    tableBody.innerHTML =
                        '<tr><td colspan="5" class="text-center py-4">No se encontraron registros</td></tr>';
                    return;
                }

                let html = '';
                currentData.forEach(user => {
                    html += `
                <tr>
                    <td class="text-center">${user.id}</td>
                    <td><span class="fw-semibold">${user.name}</span></td>
                    <td><span class="text-muted">@${user.username}</span></td>
                    <td>${formatDate(user.created_at)}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="/admin/usuarios/editar/${user.id}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${user.id}">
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

            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('es-ES', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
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

            function deleteUser(id) {
                fetch(`/admin/usuarios/editar/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content'),
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error al eliminar');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            showToast('success', data.message || 'Usuario eliminado correctamente');
                            deleteModal.hide();
                            fetchData(); // Recargar datos
                        } else {
                            showToast('error', data.message || 'Error al eliminar el usuario');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('error', 'Error al eliminar el usuario');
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
