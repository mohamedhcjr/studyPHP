<div>
    <!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->
<h1>Job-Board</h1>
 @foreach ($jobs as $job )
     <h1> {{ $job["title"]  }} :: {{ $job['salary'] }}</h1> 
 @endforeach

</div>
