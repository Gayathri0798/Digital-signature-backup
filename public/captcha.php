<?PHP
  
  // initialise image with dimensions of 120 x 30 pixels
  $image = @imagecreatetruecolor(120, 28) or die("Cannot Initialize new GD image stream");

  // set background to white and allocate drawing colours
  $background = imagecolorallocate($image, 0xFF, 0xFF, 0xFF);
  imagefill($image, 0, 0, $background);
  $linecolor = imagecolorallocate($image, 0xCC, 0xCC, 0xCC);
  $textcolor = imagecolorallocate($image, 0x33, 0x33, 0x33);

  // draw random lines on canvas
  for($i=0; $i < 6; $i++) {
    imagesetthickness($image, rand(5,9));
    imageline($image, 0, rand(0,30), 120, rand(0,30), $linecolor);
  }

  // add random digits to canvas
  $digit = '';
  for($x = 15; $x <= 95; $x += 20) {
    $digit .= ($num = rand(0, 9));
    imagechar($image, rand(3, 5), $x, rand(2, 14), $num, $textcolor);
  }

  // record digits in Cookie variable
  
  $cookie_name = "captchaCK";
  $cookie_value = $digit;
  setcookie($cookie_name, $cookie_value, time() + (86400 * 2), "/"); // 86400 = 1 day

  // display image and clean up
  header('Content-type: image/png');
  imagepng($image);
  imagedestroy($image);
?>