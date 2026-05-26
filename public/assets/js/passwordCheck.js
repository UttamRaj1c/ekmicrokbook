$('#password_validation2').on('focus',function(){
  $('.password_check').slideDown();
})

$('#password_validation2').on('blur',function(){
  $('.password_check').slideUp();
})

$('#password_validation2').on('keyup',function(){
  passValue = $(this).val();

  if (passValue.match(/[A-Z]/g)) {
    $('.uppercase').addClass('active');
  }
  else{
    $('.uppercase').removeClass('active');
  }

  if (passValue.match(/[a-z]/g)) {
    $('.lowercase').addClass('active');
  }
  else{
    $('.lowercase').removeClass('active');
  }

  if (passValue.match(/[0-9]/g)) {
    $('.digit').addClass('active');
  }
  else{
    $('.digit').removeClass('active');
  }

  if (passValue.match(/[!@#$%^&*]/g)) {
    $('.special_character').addClass('active');
  }
  else{
    $('.special_character').removeClass('active');
  }

  if (passValue.length == 8 || passValue.length > 8) {
    $('.pass_length').addClass('active');
  }
  else{
    $('.pass_length').removeClass('active');
  }

})

