<?php
// Never show technical errors to users; write them to the server log instead.
ini_set("display_errors", "0");
ini_set("log_errors", "1");

set_exception_handler(function (Throwable $e) {
    error_log("OCES unhandled error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    http_response_code(500);
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'>
          <meta name='viewport' content='width=device-width, initial-scale=1'>
          <title>Error - Online Course Enrollment System</title>
          <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'></head>
          <body class='bg-light'><div class='container mt-5' style='max-width:520px'>
          <div class='alert alert-danger'>Something went wrong. Please try again later.</div>
          <a href='index.php'>Return to the home page</a></div></body></html>";
});
?>