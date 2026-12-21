<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <link href="https://fonts.googleapis.com/css?family=Lobster+Two:400i" rel="stylesheet">
</head>
<body>
<!-- partial:index.partial.html -->
<div class="container">
    <img src="https://handy777.net/images/emmil_logo.png" alt="AB Gaming" style="width:20%; display: block; margin-left: auto; margin-right: auto;">
  <div>
    <p style="font-size:1.5rem">Congratulations {{$name}} !!!, {{$user_notice_text}}</p>
 </div>
<div style="padding-bottom: 35px;">
    <p style="font-size:1.5rem">Sincerely,<br>
AB GAMING.</p>
</div>

</div>
<!-- partial -->

<div style="margin-top:30px; padding:16px; border-top:1px solid #e5e7eb; color:#667085; text-align:center; font:12px Arial, sans-serif; line-height:1.6;">
  &copy; <?php echo date('Y'); ?> AB Gaming. All rights reserved.<br>
  <a href="{{ route('privacy.policy') }}" style="color:#246bfe; text-decoration:none;">Privacy Policy</a>
  &nbsp;&middot;&nbsp;
  <a href="{{ route('terms.conditions') }}" style="color:#246bfe; text-decoration:none;">Terms &amp; Conditions</a>
</div>

</body>
</html>
