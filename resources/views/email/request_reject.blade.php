<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Approval Request</title>
  <style>
    body { font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 40px 0; }
    .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .header { background-color: #0f4c81; color: #ffffff; padding: 30px; text-align: center; }
    .header h1 { margin: 0; font-size: 24px; }
    .content { padding: 30px; color: #333333; line-height: 1.6; }
    .details { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 20px; margin: 20px 0; }
    .details-row { display: flex; margin-bottom: 10px; }
    .details-label { font-weight: bold; width: 120px; color: #4a5568; }
    .details-value { color: #2d3748; }
    .button-container { text-align: center; margin: 30px 0; }
    .btn { display: inline-block; padding: 14px 28px; font-size: 16px; font-weight: bold; text-decoration: none; border-radius: 6px; margin: 0 10px; }
    .btn-approve { background-color: #10b981; color: #ffffff; }
    .btn-reject { background-color: #ef4444; color: #ffffff; }
    .footer { background-color: #f1f5f9; color: #64748b; text-align: center; padding: 20px; font-size: 14px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Purchase Request Rejected</h1>
    </div>
    
    <div class="content">
      <p style="font-size: 18px;">Dear {{ $mailData['staff'] ?? '' }},</p>
      <p style="font-size: 18px;">Your purchase request has been reviewed and has not been approved at this time.</p>
      <div class="details">
        <div class="details-row"><span class="details-label">Ref No.:</span><span class="details-value">{{ $mailData['ref_no'] ?? '#' }}</span></div>
        <div class="details-row"><span class="details-label">Date:</span><span class="details-value">{{ $mailData['date'] ?? 'N/A' }}</span></div>
        
      </div>
      <p  style="font-size: 18px;">Reason for Rejection:</p>
      <p  style="font-size: 18px;">{{ $mailData['reason'] ?? '' }}</p>

      <p  style="font-size: 18px;">If you require further clarification or would like to resubmit the request with additional information, please contact the approver.</p>

      <div class="button-container">
        <a href="{{ $mailData['url'] ?? '#' }}" class="btn btn-approve">VIEW</a>
      </div>
      <p   style="font-size: 18px;">Thank you for your understanding.</p>


      <p   style="font-size: 18px;">Best regards,</p>
      <p   style="font-size: 18px;">{{ $mailData['approver'] ?? '' }}</p>
    </div>
    
    <div class="footer">
      <p>This is an automated message from your internal system. Please do not reply directly to this email.</p>
    </div>
  </div>
</body>
</html>