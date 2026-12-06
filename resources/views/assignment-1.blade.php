<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Assignment 1 - Midterms</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>

<div class="container py-4">

    <div class="row">

        <div class="col-12 col-md-5 col-lg-4 mb-4 mb-md-0">

            <form class="border border-2 border-dark bg-light p-3">

                <h3 class="text-center mb-4">
                    Login
                </h3>

                <div class="row mb-3">

                    <label for="email"
                           class="col-5 col-form-label text-end">
                        Email:
                    </label>

                    <div class="col-7">

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            placeholder="name@example.com">

                    </div>

                </div>


                <div class="row mb-3">

                    <label for="password"
                           class="col-5 col-form-label text-end">
                        Password:
                    </label>

                    <div class="col-7">

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            placeholder="Password">

                    </div>

                </div>


                <div class="row">

                    <div class="col-12 d-flex justify-content-end align-items-center gap-3">

                        <a class="btn btn-primary"
                           href="#"
                           role="button">
                            Login
                        </a>

                        <a href="#">
                            Forgot password?
                        </a>

                    </div>

                </div>

            </form>

        </div>


        <div class="col-12 col-md-7 col-lg-8">

            <h1 class="text-center">
                PRICING
            </h1>

            <p class="text-center mx-auto" style="max-width: 600px;">

                Halloooo, my name is Zey, this is my assignment 1 for midterms.<br>
                How are you today? I hope you are doing well. I am doing good too, I think? lolz<br>
                Btw here are some pics I used for multimedia hahaha<br>
                I dunno what to put here anymore so babayyyyy

            </p>


            <div class="row row-cols-2 row-cols-lg-3 g-3 my-4">

                <div class="col">

                    <div class="border border-2 border-dark bg-light p-2 text-center">

                        <img
                            src="{{ asset('images/image1.jpg') }}"
                            class="img-fluid"
                            style="height: 150px; width: 100%; object-fit: cover;"
                            alt="Image 1">

                    </div>

                </div>


                <div class="col">

                    <div class="border border-2 border-dark bg-light p-2 text-center">

                        <img
                            src="{{ asset('images/image2.jpg') }}"
                            class="img-fluid"
                            style="height: 150px; width: 100%; object-fit: cover;"
                            alt="Image 2">

                    </div>

                </div>


                <div class="col">

                    <div class="border border-2 border-dark bg-light p-2 text-center">

                        <img
                            src="{{ asset('images/image3.jpg') }}"
                            class="img-fluid"
                            style="height: 150px; width: 100%; object-fit: cover;"
                            alt="Image 3">

                    </div>

                </div>


                <div class="col">

                    <div class="border border-2 border-dark bg-light p-2 text-center">

                        <img
                            src="{{ asset('images/image4.jpg') }}"
                            class="img-fluid"
                            style="height: 150px; width: 100%; object-fit: cover;"
                            alt="Image 4">

                    </div>

                </div>


                <div class="col">

                    <div class="border border-2 border-dark bg-light p-2 text-center">

                        <img
                            src="{{ asset('images/image5.jpg') }}"
                            class="img-fluid"
                            style="height: 150px; width: 100%; object-fit: cover;"
                            alt="Image 5">

                    </div>

                </div>


                <div class="col">

                    <div class="border border-2 border-dark bg-light p-2 text-center">

                        <img
                            src="{{ asset('images/image6.jpg') }}"
                            class="img-fluid"
                            style="height: 150px; width: 100%; object-fit: cover;"
                            alt="Image 6">

                    </div>

                </div>

            </div>


            <h6 class="text-center fw-bold mt-5">
                Compare Plans
            </h6>


            <div class="table-responsive">

                <table class="table text-center align-middle">

                    <thead>

                        <tr>

                            <th scope="col"></th>

                            <th scope="col">
                                Free
                            </th>

                            <th scope="col">
                                Pro
                            </th>

                            <th scope="col">
                                Enterprise
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <tr>

                            <td class="text-start">
                                Public
                            </td>

                            <td>✓</td>

                            <td>✓</td>

                            <td>✓</td>

                        </tr>


                        <tr>

                            <td class="text-start">
                                Private
                            </td>

                            <td>✓</td>

                            <td>✓</td>

                            <td></td>

                        </tr>


                        <tr>

                            <td class="text-start">
                                Permissions
                            </td>

                            <td></td>

                            <td>✓</td>

                            <td>✓</td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>

</html>