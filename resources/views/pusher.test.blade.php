<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Pusher Test</title>
    @vite('resources/js/pusher-test.js')
</head>

<body>
    <div id="app">
        <ul>
            <li v-for="message in messages" :key="message">
                {{ message }}
            </li>
        </ul>
    </div>
</body>

</html>