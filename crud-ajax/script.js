$(document).ready(function(){

    
    function loadData(){
        $.ajax({
            url: "fetch.php",
            method: "GET",
            success: function(data){
                $("#data").html(data);
            }
        });
    }

   
    loadData();

    
    
    setInterval(function(){
        loadData();
    }, 3000); 


    $("#save").click(function(){
        $.ajax({
            url: "insert.php",
            method: "POST",
            data: {
                name: $("#name").val(),
                course: $("#course").val(),
                year_level: $("#year_level").val()
            },
            success: function(){
               
                $("#name").val('');
                $("#course").val('');
                $("#year_level").val('');
                loadData();
            }
        });
    });

   
    $(document).on("click", ".delete", function(){
        let id = $(this).data("id");

        $.ajax({
            url: "delete.php",
            method: "POST",
            data: {id:id},
            success: function(){
                loadData();
            }
        });
    });

  
    $(document).on("click", ".edit", function(){
        $("#student_id").val($(this).data("id"));
        $("#name").val($(this).data("name"));
        $("#course").val($(this).data("course"));
        $("#year_level").val($(this).data("year"));
    });

    
    $("#update").click(function(){
        $.ajax({
            url: "update.php",
            method: "POST",
            data: {
                id: $("#student_id").val(),
                name: $("#name").val(),
                course: $("#course").val(),
                year_level: $("#year_level").val()
            },
            success: function(){
                $("#student_id").val('');
                $("#name").val('');
                $("#course").val('');
                $("#year_level").val('');
                loadData();
            }
        });
    });

});