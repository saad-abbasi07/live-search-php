<!DOCTYPE html>
<html>
<head>
  <title>Live Search with PHP, jQuery & Bootstrap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-body">
            <h4 class="card-title text-center mb-4">Live Search</h4>
            <input type="text" id="search" class="form-control" placeholder="Type a name...">
            <div id="result" class="mt-3"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

 <script>
  $(document).ready(function(){
    // Fetch suggestions
    $('#search').on("keyup", function(){
      var query = $(this).val();
      if (query.length > 0) {
        $.ajax({
          url: "search.php",
          method: "POST",
          data: {query: query},
          success: function(data){
            $('#result').html(data);
          }
        });
      } else {
        $('#result').html("");
      }
    });

    // Handle click on suggestion
    $(document).on("click", ".list-item", function(){
      var selectedName = $(this).text();
      $('#search').val(selectedName);
      $('#result').html("");

      // Save to search history
      $.ajax({
        url: "save_search.php",
        method: "POST",
        data: {name: selectedName}
      });
    });
  });
</script>


</body>
</html>
