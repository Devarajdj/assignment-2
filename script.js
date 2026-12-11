$(document).ready(function(){
  $("#regForm").submit(function(e){
    let phone = $("input[name='phone']").val();
    if(phone.length != 10){
      $("#msg").text("Phone must be 10 digits!").css("color","red");
      e.preventDefault(); // stop submit
    } else {
      $("#msg").text("Submitting... Please wait").css("color","green");
    }
  });
});
