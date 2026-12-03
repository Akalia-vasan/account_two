<!DOCTYPE html>
<html>
<head>
    <title>ACCounting System</title>
</head>
<body>
    <p>{{ $mailData['body'] }}</p>
  
    

    <p>Thank you</p>
    <a href="{{ $mailData['url']}}" style="display:inline-block;padding:10px 20px;background-color:#007bff;color:#fff;text-decoration:none;border-radius:5px;">Action</a>

                                        
                                            
                                    </table>
</body>
<script>
        $(document).ready(function() {
            $('#approval_reason').on('input', function() {
                $('#approval_reason_input').val($(this).val());
            });
        });
</script>
</html>