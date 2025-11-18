<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <script src="{{ asset('assets/js/register.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/styleRegister.css') }}" type="text/css">

</head>

<body><br>
    <br>
    <div class="cont">
        <form action="{{ route('store.visiteur') }}" method="post">
            @csrf
            <div class="form sign-in">
                <label>
                    <span>First Name</span>
                    <input type="text" name="firstName" required />
                </label>
                <label>
                    <span>Last Name</span>
                    <input type="text" name="lastName" required />
                </label>

                <label>
                    <span>Age</span>
                    <input type="number" name="age" id="ageInput" min="18" margin-left="50px" required />
                    <span id="ageError" class="error-message"></span>
                </label>

            <label>
                  <span>Gender</span>
            <div class="radio-buttons">
                <label class="radio-label">
                 <input type="radio" name="Gender" value="male" required>
                    Male
               </label>
               <label class="radio-label">
                 <input type="radio" name="Gender" value="female" required>
                  Female
               </label>
            </div>
            </label>

                <label>
                    <span>Phone Number </span>
                    <input type="tel" name="number">
                </label>

                <label>
                    <span>Email</span>
                    <span class="required-field">*</span> <!-- Ajout de l'étoile rouge -->
                    <input type="email" name="email" required />
                </label>
                <label>
                    <span>Thematic</span>
                    <input type="text" name="thematic" required readonly />
                    <div class="select-wrapper">
                        <select name="thematic" id="thematicSelect">
                            <option></option>
                            <option value="Toxicity">Toxicity</option>
                            <option value="Cardiac complications">Cardiac complications</option>
                            <option value="Vasculo-Oncology">Vasculo-Oncology</option>
                        </select>
                    </div>
                </label>

                <label>
                    <span>Axe</span>
                    <input type="text" name="axe" required readonly />
                    <div class="select-wrapper">
                        <select name="axe" id="axeSelectSignin"> 
                            <option></option>
                        </select>
                    </div>
                </label>


                <button type="submit" class="submit">Register</button>

            </div>
        </form>
        <form action="{{ route('store.participant') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="sub-cont">
                <div class="img">
                    <div class="img__text m--up">

                        <h3>Are you a PhD student ?<br><br>
                            Please upload your PhD file<h3>
                    </div>
                    <div class="img__text m--in">

                        <h3>if you are not a PhD student<h3>
                    </div>
                    <div class="img__btn">
                        <span class="m--up">Register</span>
                        <span class="m--in">Register</span>
                    </div>
                </div>
                <div class="form sign-up">
                    <label>
                        <span>First Name</span>
                        <input type="text" name="firstName" required />
                    </label>
                    <label>
                        <span>Last Name</span>
                        <input type="text" name="lastName" required />
                    </label>

                    <label>
                        <span>Age</span>
                        <input type="number" name="age" id="ageInput" min="24" margin-left="50px"
                            required />
                        <span id="ageError" class="error-message"></span>
                    </label>

                    <label>
                  <span>Gender</span>
            <div class="radio-buttons">
                <label class="radio-label">
                 <input type="radio" name="Gender" value="male" required>
                    Male
               </label>
               <label class="radio-label">
                 <input type="radio" name="Gender" value="female" required>
                  Female
               </label>
            </div>
            </label>

                <label>
                    <span>Phone Number </span>
                    <input type="tel" name="number">
                </label>

                    <label>
                        <span>Email</span>
                        <span class="required-field">*</span> 
                        <input type="email" name="email" required />
                    </label>

                   
                    <label>
                        <span>Thematic</span>
                        <input type="text" name="thematic" readonly required />
                        <div class="select-wrapper">
                            <select name="thematic" id="thematicSelectSignup">
                            <option></option>
                            <option value="Toxicity">Toxicity</option>
                            <option value="Cardiac complications">Cardiac complications</option>
                            <option value="Vasculo-Oncology">Vasculo-Oncology</option>
                            </select>
                        </div>
                    </label>

                    <label>
                        <span>Axe</span>
                        <input type="text" name="axe" readonly required /> 
                        <div class="select-wrapper">
                            <select name="axe" id="axeSelectSignup"> 
                                <option></option>
                            </select>
                        </div>
                    </label>

                    <label>
                        <span>PhD File</span>
                        <span class="required-field">*</span> 
                        <input type="file" name="phdFile" id="phdFileInput" style="display: none;" required />
                        <button type="button" class="upload-btn"
                            onclick="document.getElementById('phdFileInput').click();">Upload</button>
                        <span id="selectedFileName"></span>

                    </label>

                    <button type="submit" class="submit">Register</button>

                </div>
            </div>
        </form>
    </div>

    <script>
        document.querySelector('.img__btn').addEventListener('click', function() {
            document.querySelector('.cont').classList.toggle('s--signup');
        });
    </script>

</body>

</html>