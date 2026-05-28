<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rick and Morty</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color: #0f172a;
            color: white;
        }

        .card{
            transition: 0.3s;
            border: none;
        }

        .card:hover{
            transform: scale(1.05);
        }

        .status{
            font-weight: bold;
        }

        .alive{
            color: lime;
        }

        .dead{
            color: red;
        }

    </style>

</head>
<body>

    <div class="container py-5">

        <h1 class="text-center mb-5">
            👽 Rick and Morty Characters
        </h1>

        <div class="row" id="characters"></div>

    </div>

    <script>

        fetch('https://rickandmortyapi.com/api/character')
            .then(response => response.json())
            .then(data => {

                let container = document.getElementById('characters');

                data.results.forEach(character => {

                    container.innerHTML += `

                        <div class="col-md-3 mb-4">

                            <div class="card bg-dark text-white shadow-lg h-100">

                                <img src="${character.image}" class="card-img-top">

                                <div class="card-body">

                                    <h5 class="card-title">
                                        ${character.name}
                                    </h5>

                                    <p>
                                        Espécie: ${character.species}
                                    </p>

                                    <p class="status ${character.status.toLowerCase()}">
                                        ${character.status}
                                    </p>

                                </div>

                            </div>

                        </div>

                    `;
                });

            });

    </script>

</body>
</html>