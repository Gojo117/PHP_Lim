<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
    crossorigin="anonymous"></script>
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
    crossorigin="anonymous"></script>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
    crossorigin="anonymous" />
</head>

<body>
  <div class="container p-3 mt-4 shadow">
    <button
      type="button"
      id="add"
      class="btn btn-outline-dark float-end"
      data-bs-toggle="modal"
      data-bs-target="#exampleModal">
      +Add Product
    </button>

    <table class="table table-hover text-center">
      <thead>
        <tr>
          <th>Product ID</th>
          <th>Product Name</th>
          <th>QTY</th>
          <th>Price</th>
          <th>Total</th>
          <th>Image</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include "conn.php";
        $select = "SELECT * FROM `tbl_product`";
        $res = mysqli_query($conn, $select);
        while ($row = mysqli_fetch_assoc($res)) {
          echo '

                        <tr>
                            <td>' . $row['id'] . '</td>
                            <td>' . $row['ProductName'] . '</td>
                            <td>' . $row['qty'] . '</td>
                            <td>' . $row['price'] . '</td>
                            <td>' . $row['Total'] . '</td>
                            <td><img src="' . $row['img'] . '" alt="" width="30px"
                height="30px"
                class="rounded-circle"
></td>
                            <td>
                            <div class="d-flex justify-content-center gap-2">

                            <form action="Delete.php" method="post">
                            
                            <button  name="btnDelete" class="btn btn-outline-danger" onclick="return confirm(\'Are you sure??\')" value="' . $row['id'] . '" >Delete</button>
                            </form>
                            
                             
                             <button class="btn btn-outline-warning" data-bs-toggle="modal"
                                data-bs-target="#exampleModal"
                                id="edit"  >Edit</button>
                             
                            </div>
                            </td>
                        </tr>
                        ';
        }
        
        ?>
      </tbody>
    </table>
  </div>



  <!-- Modal -->
  <div
    class="modal fade"
    id="exampleModal"
    tabindex="-1"
    aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>


        <form id="form" action="insert.php" method="post" enctype="multipart/form-data">
          <div class="modal-body">
            <div class="container">
              <input type="hidden" name="id" id="id">
              <div class="mb-2">
                <label for="" class="form-label">Product Name</label>
                <input
                  type="text"
                  class="form-control"
                  name="pro_name"
                  id="pro_name"
                  placeholder="Enter Product Name" />
              </div>
              <div class="mb-2">
                <label for="" class="form-label">Qty</label>
                <input
                  type="number"
                  class="form-control"
                  name="qty"
                  id="qty"
                  placeholder="Enter QTY" />
              </div>
              <div class="mb-2">
                <label for="" class="form-label">Price</label>
                <input
                  type="number"
                  class="form-control"
                  name="price"
                  id="price"
                  placeholder="Enter Price" />
              </div>
              <div class="mb-2">
                <label for="" class="form-label">Image</label>
                <input type="hidden" id="file" name="file">
                <input type="file" id="image" class="form-control" name="image" />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button

              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" id="update" name="btnUpdate" class="btn btn-primary">Update</button>
            <button type="submit" id="save" class="btn btn-primary" name="btnSave">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>
<script>
  $(document).ready(function() {
    $('#add').click(function() {
      $('#update').hide()
      $('#save').show()
      $('#exampleModalLabel').text('Add Product')
      $('#form').attr('action', 'insert.php')
      $('#form')[0].reset()
    })
    $(document).on('click', '#edit', function() {
      $('#update').show()
      $('#save').hide()
      $('#exampleModalLabel').text('Edit Product')
      $('#form').attr('action', 'edit.php')

      const row = $(this).closest('tr');
      const id = row.find('td:eq(0)').text().trim()
      const name = row.find('td:eq(1)').text().trim()
      const qty = row.find('td:eq(2)').text().trim()
      const price = row.find('td:eq(3)').text().trim()
      const image = row.find('td:eq(5) img').attr('src');

      $('#pro_name').val(name)
      $('#qty').val(qty)
      $('#price').val(price)
      $('#file').val(image)
      $('#id').val(id)
    })
  })
</script> 