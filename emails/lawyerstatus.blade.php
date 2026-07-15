<h2>Hello {{ $lawyer }}</h2>

@if($status == 'approved')
    <p>Congratulations! Your lawyer account has been approved.</p>
    @elseif($status == 'pending')
     <p>you are still pending</p>

@else
    <p>Sorry! Your lawyer account has been rejected.</p>
@endif

<p>Thank you.</p>