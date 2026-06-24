<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship Records</title>
    <link href="bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .status-badge {
            border-radius: 999px;
            padding: 0.35rem 0.85rem;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }
        .status-pending { background: #fd7e14; color: #fff; }
        .status-active, .status-completed { background: #198754; color: #fff; }
        .icon-btn {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
        }
        table.table td,
        table.table th {
            text-align: center;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Internship Records</h1>
            <button class="btn btn-primary" id="addRecordBtn">Add New Record</button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>University</th>
                        <th>Courses</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Department</th>
                        <th>Work Arrangement</th>
                        <th>Hours Required</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="recordsBody"></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="recordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="recordForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Add Internship Record</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="recordId" name="id">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" id="fullName" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Student ID</label>
                                <input type="text" name="student_id" id="studentId" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">University</label>
                                <input type="text" name="university" id="university" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Courses</label>
                                <select name="courses" id="courses" class="form-select" required>
                                    <option value="">Select course</option>
                                    <option value="BSCS">BSCS</option>
                                    <option value="BSOA">BSOA</option>
                                    <option value="BTVTED">BTVTED</option>  
                                    <option value="ICT">ICT</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="startDate" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" id="endDate" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <input type="text" name="department" id="department" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Work Arrangement</label>
                                <select name="work_arrangement" id="workArrangement" class="form-select">
                                    <option value="On-site">On-site</option>
                                    <option value="Remote">Remote</option>
                                    <option value="Hybrid">Hybrid</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hours Required</label>
                                <input type="number" name="hours_required" id="hoursRequired" class="form-control" min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="Active">Active</option>
                                    <option value="Completed">Completed</option>
                                    <option value="Pending">Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Save Record</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="deleteConfirmText" class="mb-0"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const recordModal = new bootstrap.Modal(document.getElementById('recordModal'));

        function refreshRecords() {
            $.getJSON('request.php?action=fetch', function(data) {
                let html = '';
                if (data.length === 0) {
                    html = '<tr><td colspan="12" class="text-center">No records found.</td></tr>';
                } else {
                    data.forEach(item => {
                        const statusClass = item.status === 'Pending' ? 'status-pending' : 'status-active';
                    const statusText = item.status === 'Pending' ? 'Pending' : (item.status === 'Active' ? 'Active' : 'Completed');
                    html += `<tr>
                            <td>${item.id}</td>
                            <td>${item.student_id}</td>
                            <td>${item.full_name}</td>
                            <td>${item.university}</td>
                            <td>${item.courses}</td>
                            <td>${item.start_date || ''}</td>
                            <td>${item.end_date || ''}</td>
                            <td>${item.department || ''}</td>
                            <td>${item.work_arrangement || ''}</td>
                            <td>${item.hours_required || 0}</td>
                            <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                            <td>
                                <button class="btn btn-outline-secondary btn-sm icon-btn editBtn" data-id="${item.id}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm icon-btn deleteBtn" data-id="${item.id}" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                    });
                }
                $('#recordsBody').html(html);
            });
        }

        $('#addRecordBtn').click(function() {
            $('#recordForm')[0].reset();
            $('#recordId').val('');
            $('#modalTitle').text('Add Internship Record');
            recordModal.show();
        });

        $('#recordForm').submit(function(e) {
            e.preventDefault();
            $.post('request.php?action=save', $(this).serialize(), function(response) {
                if (response.status === 'success') {
                    recordModal.hide();
                    refreshRecords();
                } else {
                    alert(response.message || 'Unable to save record.');
                }
            }, 'json');
        });

        $(document).on('click', '.editBtn', function() {
            const id = $(this).data('id');
            $.getJSON('request.php?action=fetch_single&id=' + id, function(item) {
                if (!item || !item.id) {
                    alert('Record not found.');
                    return;
                }
                $('#recordId').val(item.id);
                $('#fullName').val(item.full_name);
                $('#studentId').val(item.student_id);
                $('#university').val(item.university);
                $('#courses').val(item.courses);
                $('#startDate').val(item.start_date);
                $('#endDate').val(item.end_date);
                $('#department').val(item.department);
                $('#workArrangement').val(item.work_arrangement);
                $('#hoursRequired').val(item.hours_required);
                $('#status').val(item.status);
                $('#modalTitle').text('Edit Internship Record');
                recordModal.show();
            });
        });

        const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        let deleteRecordId = null;

        $(document).on('click', '.deleteBtn', function() {
            deleteRecordId = $(this).data('id');
            const row = $(this).closest('tr');
            const studentId = row.find('td').eq(1).text();
            const studentName = row.find('td').eq(2).text();
            $('#deleteConfirmText').text(`Are you sure you want to delete ${studentName} (Student ID: ${studentId})?`);
            deleteModal.show();
        });

        $('#confirmDeleteBtn').click(function() {
            if (!deleteRecordId) return;
            $.post('request.php?action=delete', { id: deleteRecordId }, function(response) {
                deleteModal.hide();
                deleteRecordId = null;
                if (response.status === 'success') {
                    refreshRecords();
                } else {
                    alert(response.message || 'Unable to delete record.');
                }
            }, 'json');
        });

        refreshRecords();
    </script>
</body>
</html>