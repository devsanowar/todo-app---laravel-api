<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Information Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f2f6fc;
        }

        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            font-weight: 500;
        }

        .table thead {
            background-color: #e9f0fb;
        }
    </style>
</head>

<body>

    <div class="container my-5">
        <div class="card p-4">
            <h4 class="mb-4 text-center">🎓 Add Student Information</h4>

            <!-- Student Info Form -->
            <form id="studentForm">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Enter full name"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" placeholder="Enter email" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="phone" placeholder="Enter phone number">
                    </div>
                    <div class="col-md-6">
                        <label for="class" class="form-label">Class</label>
                        <select class="form-select" id="class" required>
                            <option selected disabled>Choose...</option>
                            <option>Class 6</option>
                            <option>Class 7</option>
                            <option>Class 8</option>
                            <option>Class 9</option>
                            <option>Class 10</option>
                        </select>
                    </div>
                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-primary px-4">Add Student</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Student Table -->
        <div class="card p-4 mt-5">
            <h5 class="mb-3">📋 Student List</h5>
            <div class="table-responsive">
                <table class="table align-middle table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Class</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="studentTable">
                        <!-- Dynamic Rows -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });

    function loadStudentsInfo() {
        $.get("{{ route('student.index') }}", function(data) {
            //ট্যাগের ভিতরের সব পুরনো কনটেন্ট মুছে ফেলে, যাতে নতুনভাবে ডেটা লোড করে সেখানে দেখানো যায়।
            $('#studentTable').html('');
            $.each(data, function(index, student){
                $('#studentTable').append(`
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>
                        <td>${student.class}</td>
                        <td>—</td>
                    </tr>
                `);
            });
        });
    }

    $(document).ready(function(){
        loadStudentsInfo();

        $('#studentForm').submit(function(e){
            e.preventDefault();
            let name = $('#name').val();
            let email = $('#email').val();
            let phone = $('#phone').val();
            let classValue = $('#class').val();
            // let url = $('#storeUrl').val();

            $.ajax({
                url : 'api/students/store',
                type : 'POST',
                data : {
                    name : name,
                    email : email,
                    phone : phone,
                    class : classValue,
                },
                success:function(response){
                    $('#studentForm')[0].reset();
                    // রিফ্রেশ না করেই নতুন ডেটা দেখাও
                    loadStudentsInfo();
                },
                error: function(xhr) {
                    alert('Error: ' + xhr.responseJSON.message);
                }
            });
        });
    });
</script>



</body>

</html>
