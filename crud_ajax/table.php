<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee List</title>
  <!-- bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
    crossorigin="anonymous" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- jqury -->
  <script
    src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"></script>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      background: #f4f6f8;
      padding: 40px;
    }

    .card {
      max-width: 1100px;
      margin: auto;
      background: #fff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .header h2 {
      font-weight: 600;
    }

    .add-btn {
      background: #3b5bfd;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background: #1f2428;
      color: #fff;
    }

    thead th {
      text-align: left;
      padding: 14px;
      font-size: 13px;
    }

    tbody td {
      padding: 14px;
      border-bottom: 1px solid #e6e6e6;
      vertical-align: middle;
      font-size: 14px;
    }

    .profile {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
    }

    .name {
      font-weight: 600;
    }

    .badge {
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 12px;
      color: #fff;
    }

    .male {
      background: #3b5bfd;
    }

    .female {
      background: #ff2f92;
    }

    .salary {
      font-weight: 600;
    }

    .btn {
      padding: 6px 20px;
      font-size: 13px;
      border-radius: 6px;
      cursor: pointer;
      border: 1px solid;
      background: #fff;
    }

    .edit {
      color: #3b5bfd;
      border-color: #3b5bfd;
    }

    .delete {
      color: #ff3b3b;
      border-color: #ff3b3b;
      margin-left: 6px;
    }

    @media (max-width: 768px) {
      table {
        font-size: 12px;
      }
    }
  </style>
</head>

<body>
  <div class="card">
    <div class="header">
      <h2>Employee List</h2>
      <button
        class="add-btn"
        data-bs-toggle="modal"
        data-bs-target="#employeeModal"
        id="add">
        + Employee
      </button>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>PROFILE</th>
          <th>NAME</th>
          <th>GENDER</th>
          <th>EMAIL</th>
          <th>POSITION</th>
          <th>SALARY</th>
          <th>CREATED</th>
          <th>UPDATED</th>
          <th>ACTION</th>
        </tr>
      </thead>

      <tbody>
        <?php
        require "connection.php";
        $select = "SELECT * FROM tbl_employee";
        $res = mysqli_query($conn, $select);
        while ($row = mysqli_fetch_assoc($res)) {
          echo '      
                  <tr>
                            <td>' . $row['id'] . '</td>
                            <td>  <img src="' . $row['profile'] . '" alt="" width="30px"height="30px" class="rounded-circle"></td>
                            <td>' . $row['name'] . '</td>
                            <td>' . $row['gender'] . '</td>
                            <td>' . $row['email'] . '</td>
                            <td>' . $row['position'] . '</td>
                            <td>' . $row['salary'] . '</td>
                            <td>' . $row['created_at'] . '</td>
                            <td>' . $row['updated_at'] . '</td>

                            <td>
                           <div class="d-flex justify-content-center gap-2">

                           
                            
                            <button type="button" id="btnDelete" name="btnDelete" class="btn btn-outline-danger"  >Delete</button>
                          
                             <button  class="btn btn-outline-warning" 
                                 data-bs-toggle="modal"
                                   data-bs-target="#employeeModal"
                                 id="edit"     >Edit</button>
                             
                            </div>
                            </td>
           
          </tr>
';
        }
        ?>

      </tbody>
    </table>
  </div>
</body>
<div class="modal fade" id="employeeModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">

      <!-- Header -->
      <div class="modal-header border-0">
        <h5 class="modal-title fw-semibold" id="header">Add Employee</h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"></button>
      </div>
      <form id="form" action="insert.php" method="post" enctype="multipart/form-data">

        <!-- Body -->
        <div class="modal-body px-4">
          <input type="text" id="id" name="id">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input
              name="name"
              id="name"
              type="text"
              class="form-control"
              placeholder="Enter full name" />
          </div>

          <div class="mb-3">
            <label class="form-label">Gender</label>
            <select class="form-select" name="gender" id="gender">
              <option selected disabled>Select gender</option>
              <option>Male</option>
              <option>Female</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input
              name="email"
              id="email"
              type="email"
              class="form-control"
              placeholder="Enter email address" />
          </div>

          <div class="mb-3">
            <label class="form-label">Position</label>
            <select class="form-select" name="position" id="position">
              <option selected disabled>Select position</option>
              <option>web_Developer</option>
              <option>Moblie_Developer</option>
              <option>HR</option>
              <option>Designer</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Salary</label>
            <input
              name="salary"
              id="salary"
              type="number"
              class="form-control"
              placeholder="Enter salary amount" />
          </div>

          <!-- Profile -->
          <div class="mb-3">
            <label class="form-label">Profile</label>
            <div class="d-flex align-items-center gap-3">
              <img
                src="https://i.pinimg.com/736x/85/67/a1/8567a1f2dd7594d5ffb2045fec0a14dc.jpg"
                class="rounded-circle"
                width="100"
                height="100"
                id="image" />
              <input
                type="file"
                id="profile"
                name="profile"
                class="form-control" />
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer border-0 px-4 pb-4">
          <button class="btn btn-outline-danger" data-bs-dismiss="modal">
            Close
          </button>
          <button type="button" class="btn btn-outline-primary" id="update">Update</button>
          <button type="button" class="btn btn-outline-info" data-bs-dismiss="modal" id="save">Save Employee</button>
        </div>
    </div>
  </div>
</div>
</form>

</html>
<script>
  $(document).ready(function() {
    $("#profile").hide();
    $("#image").click(function() {
      $("#profile").click();
    });
    $("#profile").change(function() {
      const file = this.files[0];
      if (file) {
        const img = URL.createObjectURL(file);
        $("#image").attr("src", img);
      }
    });

    $('#save').click(function() {
      const profile = $('#profile')[0].files[0];
      const name = $('#name').val();
      const gender = $('#gender').val();
      const email = $('#email').val();
      const position = $('#position').val();
      const salary = $('#salary').val();
      let formdata = new FormData()
      formdata.append('profile', profile)
      formdata.append('name', name)
      formdata.append('gender', gender)
      formdata.append('email', email)
      formdata.append('position', position)
      formdata.append('salary', salary)
      $.ajax({
        url: 'insert.php',
        method: 'POST',
        data: formdata,
        contentType: false,
        dataType: 'json',
        processData: false,
        success: function(res) {
          $('tbody').append(`
               <tr>
                            <td>${res.id}</td>
                            <td><img src="${res.profile}" alt="" width="30px"height="30px" class="rounded-circle"></td>
                            <td>${name}</td>
                            <td>${gender}</td>
                            <td>${email}</td>
                            <td>${position}</td>
                            <td>${salary}</td>
                            <td>${res.created_at}</td>
                            <td>${res.updated_at}</td>

                            <td>
                           <div class="d-flex justify-content-center gap-2">

                            
                            
                            <button type="button"  name="btnDelete" id="btnDelete" class="btn btn-outline-danger"  >Delete</button>
                           
                            
                             
                             <button class="btn btn-outline-warning" data-bs-toggle="modal"
                                data-bs-target="#exampleModal"
                                id="edit"   >Edit</button>
                             
                            </div>
                            </td>
           
          </tr>
          `)
          $('#form')[0].reset()
        }

      })
    })
    $('#add').click(function() {
      $('#update').hide()
      $('#save').show()
      $('#header').text('Add Product')
      $('#form').attr('action', 'insert.php')
      $('#form')[0].reset()
      $('#image').attr('src', 'https://i.pinimg.com/736x/85/67/a1/8567a1f2dd7594d5ffb2045fec0a14dc.jpg')

    })
    $(document).on('click', '#edit', function() {
      $('#update').show()
      $('#save').hide()
      $('#header').text('Edit Product')
      $('#form').attr('action', 'update.php')

      const row = $(this).closest('tr')
      const id = row.find('td:eq(0)').text().trim()
      const name = row.find('td:eq(2)').text().trim()
      const gender = row.find('td:eq(3)').text().trim()
      const email = row.find('td:eq(4)').text().trim()
      const position = row.find('td:eq(5)').text().trim()
      const salaryText = row.find('td:eq(6)').text().trim();
      const salary = salaryText.slice(1);
      const profile = row.find('td:eq(1) img').attr('src')
      console.log(profile);
      $('#id').val(id)
      $('#name').val(name)
      $('#gender').val(gender)
      $('#email').val(email)
      $('#position').val(position)
      $('#salary').val(salaryText)
      $('#image ').attr('src', profile)


      $(document).on('click', '#update', function() {


        const profile = $('#profile')[0].files[0];
        const name = $('#name').val()
        const gender = $('#gender').val()
        const email = $('#email').val()
        const position = $('#position').val()
        const salary = $('#salary').val()
        let formdata = new FormData()
        formdata.append('id', id)
        formdata.append('profile', profile)
        formdata.append('name', name)
        formdata.append('gender', gender)
        formdata.append('email', email)
        formdata.append('position', position)
        formdata.append('salary', salary)

        $.ajax({
          url: 'update.php',
          method: 'POST',
          data: formdata,
          contentType: false,
          processData: false,
          success: function(response) {
            alert(response)
            $('tbody tr').each(function() {
              if ($(this).find('td:eq(0)').text().trim() == id) {
                $(this).find('td:eq(2)').text(name);
                $(this).find('td:eq(3)').html(`
                                    <span class="badge badge-gender-male">${gender}</span>
                                `);
                $(this).find('td:eq(4)').text(email);
                $(this).find('td:eq(5)').html(`
                                    <p class="text-danger">${position}</p>
                                `);
                $(this).find('td:eq(6)').text(salary);
                const image = $('#image').attr('src');
                $(this).find('td:eq(1) img').attr('src', image);
              }
            });
            $('#form')[0].reset()
          }
        })
      })


    })
    $(document).on('click', '#btnDelete', function() {
      const row = $(this).closest('tr')
      const id = row.find('td:eq(0)').text().trim()
      if (!confirm('jg delete ot?')) return
      $.ajax({
        url: 'Delete.php',
        method: 'POST',
        data: {
          id
        },
        success: function(res) {
          // if(res=='success'){
          row.remove()
          // }else{
          //   alert(123)
          // }
        }


      })
    })

    $(document).on('click', '#update', function() {


      const profile = $('#profile')[0].files[0];
      const name = $('#name').val()
      const gender = $('#gender').val()
      const email = $('#email').val()
      const position = $('#position').val()
      const salary = $('#salary').val()
      let formdata = new FormData()
      formdata.append('id', id)
      formdata.append('profile', profile)
      formdata.append('name', name)
      formdata.append('gender', gender)
      formdata.append('email', email)
      formdata.append('position', position)
      formdata.append('salary', salary)

      $.ajax({
        url: 'update.php',
        method: 'POST',
        data: formdata,
        contentType: false,
        processData: false,
        success: function(response) {
          alert(response)
          row.html(`
                <td>${id}</td>
                <td><img src="${profile}" class="avatar"></td>
                <td class="fw-semibold">${name}</td>
                <td><span class="badge badge-gender-male">${gender}</span></td>
                <td>${email}</td>
                <td>${position}</td>
                <td class="salary">$${salary}</td>
                <td>1234</td>
                <td>12345</td>
                <td>
                    <button data-bs-toggle="modal" data-bs-target="#exampleModal" id="edit"
                    class="btn btn-sm btn-outline-primary">Edit</button>
                    <button id="btnDelete" class="btn btn-sm btn-outline-danger">Delete</button>
                </td>
            `)
          // $('#form')[0].reset()
        }
      })
    })

  });
</script>