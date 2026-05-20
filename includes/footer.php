
<style>
    .countrycode {
        width: 110px !important;
    }

    #selectBudget,
    #countryCode,
    #selectPrefer {
        background-color: #0e0e1c;

    }

    .wahtsapp {
        display: none;
    }


    .btn-whatsapp-pulse {
        z-index: 100;
        background: #25d366;
        color: white;
        position: fixed;
        bottom: 15px;
        left: 20px;
        font-size: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 0;
        height: 0;
        padding: 30px;
        text-decoration: none;
        border-radius: 50%;
        animation-name: pulse;
        animation-duration: 1.5s;
        animation-timing-function: ease-out;
        animation-iteration-count: infinite;
    }



    .btn-whatsapp-pulse i {
        color: #fff;
        /* margin-top: px; */
        font-size: 30px;
    }

    .btn-whatsapp-pulse a {
        align-items: center;
        text-align: center;
        margin-top: -5px;
    }

    .btn-whatsapp-pulse a:hover {
        display: block !important;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.5);
        }

        80% {
            box-shadow: 0 0 0 14px rgba(37, 211, 102, 0);
        }
    }

    .captchaRequired {
        text-align: center;
        color: red;
        padding: 10px 0 0 0;
        font-size: 15px;
    }

    .pleaseWaitBtn {
        background-color: #0a78be7a;
        display: none;
        cursor: not-allowed;
        margin-bottom: 0;

    }

    #preferOption2 {
        background-color: #000 !important;
        /* Dropdown background */
        color: #fff;
    }
</style>



<div class="modal" id="form_modal">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 1000px; border-end-end-radius: 10px;">
        <div class="modal-content">
            <div class="modal-header">
                <button aria-label="Link" id="close_modal" rel="noopener noreferrer" type="button" class="close_common" data-dismiss="modal">

                    ✕
                </button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5" style="padding: 0;">
                            <div class="modalbg">
                                <h4>Giving your vision
                                    a smooth transition
                                    to reality
                                </h4>
                                <p>Smoothly transition your vision into reality by setting clear goals, taking actionable steps, and staying adaptable—turning ideas into tangible outcomes with persistence and a focused approach. </p>
                                <div id="demo" class="carousel slide" data-ride="carousel">
                                    <!-- The slideshow -->
                                    <div class="carousel-inner">
                                        <div class="carousel-item active">
                                            <img loading="lazy" data-src="assets/images/pos_modal_slider.webp"
                                                src="https://sisgain.ae/assets/images/pos_modal_slider.webp"
                                                style="width: 100%; height: auto;" alt="pos slider">
                                        </div>

                                        <div class="carousel-item ">
                                            <img loading="lazy" data-src="assets/images/hms_modal_slider.webp"
                                                src="https://sisgain.ae/assets/images/hms_modal_slider.webp" alt="hms slider">
                                        </div>

                                        <div class="carousel-item ">
                                            <img loading="lazy"
                                                data-src="assets/images/telemedicine_modal_slider.webp"
                                                src="https://sisgain.ae/assets/images/telemedicine_modal_slider.webp"
                                                alt="telemedicine slider">
                                        </div>

                                        <div class="carousel-item ">
                                            <img loading="lazy" data-src="assets/images/rpm_modal_slider.webp"
                                                src="https://sisgain.ae/assets/images/rpm_modal_slider.webp" alt="RPM slider">
                                        </div>

                                        <div class="carousel-item ">
                                            <img loading="lazy" data-src="assets/images/ott_modal_slider.webp"
                                                src="https://sisgain.ae/assets/images/ott_modal_slider.webp" alt="OTT slider">
                                        </div>

                                        <div class="carousel-item ">
                                            <img loading="lazy" data-src="assets/images/fitness_modal_slider.webp"
                                                src="https://sisgain.ae/assets/images/fitness_modal_slider.webp" alt="Fitness slider">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <form action="webMailer" method="post" class="modal_form2" onsubmit="return modalformnnq();">
                                <input type="hidden" name="preventfromrobo">
                                <input type="hidden" name="comingfrom" value="<?php echo $formdata ?>">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="name" placeholder="Name*">
                                </div>

                                <div class="form-group">
                                    <input type="text" class="form-control" name="email" placeholder="Email*">
                                </div>

                                <div class="form-group d-flex">
                                    <select name="countrycode" class="countrycode" style="padding-left:10px;border-radius: 30px 0px 0px 30px;"></select>
                                    <input style="border-radius: 0px 30px 30px 0px;" type="tel" class="form-control" name="number" placeholder="Contact Number*">
                                </div>

                                <div class="form-group">
                                    <select class="form-control" name="budget" aria-label="Budget" autocomplete="off" required="">
                                        <option value="">Budget</option>
                                        <option value="Below AED 30K">Below AED 30K</option>
                                        <option value="AED 30K - AED 50K">AED 30K - AED 50K</option>
                                        <option value="AED 50K - AED 100K">AED 50K - AED 100K</option>
                                        <option value="AED 100K and more">AED 100K and more</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <select class="form-control" id="preferOption" name="prefer" aria-label="I prefer to" required="">
                                        <option value="">I prefer to</option>
                                        <!--<option value="App development">App development</option>-->
                                        <!--<option value="Web development">Web development</option>-->
                                        <!--<option value="Software development">Software development</option>-->
                                        <option value="Healthcare Software & App Solutions">Healthcare Software & App Solutions</option>
                                        <option value="AI Solutions">AI Solutions</option>
                                        <option value="Blockchain Solutions">Blockchain Solutions</option>
                                        <option value="Fintech App Solutions">Fintech App Solutions</option>
                                        <option value="AR/VR App Solutions">AR/VR App Solutions</option>
                                        <option value="Mobile & Web App Solutions">Mobile & Web App Solutions</option>
                                        <option value="AI-Powered CRM & ERP Solutions">AI-Powered CRM & ERP Solutions</option>
                                        <option value="Gaming App Solutions">Gaming App Solutions</option>
                                        <option value="Real Estate Software Solutions">Real Estate Software Solutions</option>
                                        <option value="Logistics Software Solutions">Logistics Software Solutions</option>
                                        <option value="Aviation Software Solutions">Aviation Software Solutions</option>
                                        <option value="Enterprise Software Solutions">Enterprise Software Solutions</option>
                                        <option value="Fitness App Solutions">Fitness App Solutions</option>
                                        <option value="OTT Platform Solutions">OTT Platform Solutions</option>
                                        <option value="Restaurant POS Software – SaleSpot">Restaurant POS Software – SaleSpot</option>
                                        <option value="Hospitality Management Software Solutions">Hospitality Management Software Solutions</option>
                                        <option value="Team extension">Team extension</option>
                                        <option value="DevOps">DevOps</option>
                                        <option value="Product engineering">Product engineering</option>
                                        <option value="IoT">IoT</option>
                                        <option value="Digital Transformation">Digital Transformation</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" rows="3" name="query" placeholder="Message"></textarea>
                                </div>

                                <div class="form-group">
                                    <div class="g-recaptcha" data-sitekey="6LcxQBAqAAAAANggalygCp7-jGt-FoAb4tqHcCF9" data-callback="verifyCaptcha">
                                    </div>
                                    <p class="captchaRequired"></p>
                                </div>
                                <button type="submit" class="buttonhide" name="contactForm">Submit</button>
                                <button class="buttonshow pleaseWaitBtn" disabled>Please Wait</button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let options = document.getElementById("preferOption").options;
        for (let option of options) {
            if (option.value.includes("SaleSpot")) {
                // Replace "SaleSpot" with a bold Unicode version
                option.text = "POS Software Solutions - 𝗦𝗮𝗹𝗲𝗦𝗽𝗼𝘁";
            }
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var currentUrl = window.location.href;
        var modal = document.getElementById("form_modal");
        var closeBtn = document.getElementById("close_modal"); // Assuming your close button has this ID

        // Show modal after 10 seconds if NOT on "restaurant-pos-systems" page
        if (!currentUrl.includes("restaurant-pos-systems")) {
            setTimeout(function() {
                if (modal) {
                    modal.style.display = "block"; // Show modal
                }
            }, 10000);
        }

        // Close modal when the close button is clicked
        if (closeBtn) {
            closeBtn.addEventListener("click", function() {
                modal.style.display = "none"; // Hide modal
            });
        }
    });
</script>

<?php
$current_page = basename($_SERVER['REQUEST_URI']);

if($current_page != 'thankyou' && $current_page != 'thankyou.php'){
?>
<section class="form_section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h5>Our Technology Experts are Change Catalysts</h5>
                <p>Book a Free Consultation Call with Our Experts Today</p>
            </div>
            <div class="col-lg-6">
                <div class="form_box">
                    <form action="webMailer" method="post" onsubmit="return modalformnnq();">
                        <input type="hidden" name="preventfromrobo">
                        <input type="hidden" name="comingfrom" value="<?php echo $formdata ?>">

                        <div class="form-group">
                            <input type="text" class="form-control" name="name" placeholder="Name*" autocomplete="off" required>
                        </div>

                        <div class="form-group">
                            <input type="text" class="form-control" name="email" placeholder="Email*" autocomplete="off" required>
                        </div>

                        <div class="form-group d-flex">
                            <select name="countrycode" class="countrycode" id="countryCode"></select>
                            <input type="tel" class="form-control" name="number" placeholder="Contact Number*" minlength="10" maxlength="10" autocomplete="off" required>
                        </div>


                        <div class="form-group">
                            <select id="selectBudget" class="form-control" name="budget" aria-label="Budget" autocomplete="off" required>
                                <option value="">Budget</option>
                                <option value="Below AED 30K">Below AED 30K</option>
                                <option value="AED 30K - AED 50K">AED 30K - AED 50K</option>
                                <option value="AED 50K - AED 100K">AED 50K - AED 100K</option>
                                <option value="AED 100K and more">AED 100K and more</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <select class="form-control" name="prefer" aria-label="I prefer to" id="selectPrefer" autocomplete="off" required>
                                <option value="">I prefer to</option>
                                <!--<option value="App development">App development</option>-->
                                <!--<option value="Web development">Web development</option>-->
                                <!--<option value="Software development">Software development</option>-->
                                <option value="Healthcare Software & App Solutions">Healthcare Software & App Solutions</option>
                                <option value="AI Solutions">AI Solutions</option>
                                <option value="Blockchain Solutions">Blockchain Solutions</option>
                                <option value="Fintech App Solutions">Fintech App Solutions</option>
                                <option value="AR/VR App Solutions">AR/VR App Solutions</option>
                                <option value="Mobile & Web App Solutions">Mobile & Web App Solutions</option>
                                <option value="AI-Powered CRM & ERP Solutions">AI-Powered CRM & ERP Solutions</option>
                                <option value="Gaming App Solutions">Gaming App Solutions</option>
                                <option value="Real Estate Software Solutions">Real Estate Software Solutions</option>
                                <option value="Logistics Software Solutions">Logistics Software Solutions</option>
                                <option value="Aviation Software Solutions">Aviation Software Solutions</option>
                                <option value="Enterprise Software Solutions">Enterprise Software Solutions</option>
                                <option value="Fitness App Solutions">Fitness App Solutions</option>
                                <option value="OTT Platform Solutions">OTT Platform Solutions</option>
                                <option value="Restaurant POS Software – SaleSpot">Restaurant POS Software – SaleSpot</option>
                                <option value="Hospitality Management Software Solutions">Hospitality Management Software Solutions</option>
                                <option value="Team extension">Team extension</option>
                                <option value="DevOps">DevOps</option>
                                <option value="Product engineering">Product engineering</option>
                                <option value="IoT">IoT</option>
                                <option value="Digital Transformation">Digital Transformation</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <textarea class="form-control" rows="2" name="query" placeholder="Message"></textarea>
                        </div>
                        <div class="form-group">
                            <div class="g-recaptcha" data-sitekey="6LcxQBAqAAAAANggalygCp7-jGt-FoAb4tqHcCF9" data-callback="verifyCaptcha">
                            </div>
                            <p class="captchaRequired"></p>
                        </div>
                        <button type="submit" class="buttonhide" name="contactForm">Submit</button>
                        <button class="buttonshow pleaseWaitBtn" disabled>Please Wait</button>
                    </form>

                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            let options = document.getElementById("preferOption2").options;
                            for (let option of options) {
                                if (option.value.includes("SaleSpot")) {
                                    // Replace "SaleSpot" with a bold Unicode version
                                    option.text = "POS Software Solutions - 𝗦𝗮𝗹𝗲𝗦𝗽𝗼𝘁";
                                }
                            }
                        });
                    </script>

                </div>
            </div>
        </div>
    </div>
</section>

<?php } ?>

<?php

/* =========================
   LOAD .ENV FILE
========================= */

// function loadEnv($path)
// {
//     if (!file_exists($path)) {
//         die(".env file not found");
//     }

//     $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

//     foreach ($lines as $line) {

//         if (strpos(trim($line), '#') === 0) {
//             continue;
//         }

//         list($name, $value) = explode('=', $line, 2);

//         $_ENV[trim($name)] = trim($value);
//     }
// }

// /* =========================
//    LOAD ENV
// ========================= */

// loadEnv(__DIR__ . '/../../.env');
// /* =========================
//    DATABASE CONNECTION
// ========================= */

// $servername = $_ENV['DB_HOST'];
// $username   = $_ENV['DB_USER'];
// $password   = $_ENV['DB_PASSWORD'];
// $database   = $_ENV['DB_NAME'];
// $port       = $_ENV['DB_PORT'];

// /* =========================
//    MYSQL CONNECTION
// ========================= */

// $conn = new mysqli(
//     $servername,
//     $username,
//     $password,
//     $database,
//     $port
// );

// /* =========================
//    CHECK CONNECTION
// ========================= */

// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// echo "success";

// /* =========================
//    FETCH BLOGS
// ========================= */

// $sql = "SELECT p.*, c.name AS category_name 
//         FROM posts p 
//         LEFT JOIN categories c ON p.category_id = c.id 
//         ORDER BY p.createdDate DESC 
//         LIMIT 10";

// $result = $conn->query($sql);

// if ($result->num_rows > 0) {

//     echo "<section class='blog_reviews_sec'>";
//     echo "<div class='blog_slider-container'>";
//     echo "<h5>Latest Blogs</h5>";
//     echo "<div class='blog_slider-track'>";

//     while ($row = $result->fetch_assoc()) {

//         echo "<div class='blog_slide'>";
//         echo "<div class='blog_card'>";

//         echo "<a href='https://sisgain.ae/blogs/" . htmlspecialchars($row['slug']) . "' class='blog_card_a'>";

//         echo "<img loading='lazy'
//         src='https://sisgain.com/aeblogs/aeBlogbackend" . htmlspecialchars($row['banner_image']) . "'
//         height='170'
//         width='370'
//         alt='sisgain blog'>";

//         echo "<div style='padding: 1rem 0 0 0;'>";

//         echo "<span class='blog_category_box'>"
//             . htmlspecialchars($row['category_name']) .
//             "</span>";

//         echo "<h6>"
//             . htmlspecialchars($row['title']) .
//             "</h6>";

//         echo "<p>"
//             . htmlspecialchars($row['description']) .
//             "</p>";

//         echo "<p style='display:flex;justify-content:space-between;margin-bottom:0'>";

//         echo "<span>
//                 <i class='fa fa-user-o'></i> "
//             . htmlspecialchars($row['authorName']) .
//             "</span>";

//         echo "<span>
//                 <i class='fa fa-calendar'></i> "
//             . date('M, d Y', strtotime($row['createdDate'])) .
//             "</span>";

//         echo "</p>";

//         echo "</div>";
//         echo "</a>";
//         echo "</div>";
//         echo "</div>";
//     }

//     echo "</div>";

//     echo "<button class='blog_arrow blog_arrow-left' aria-label='left arrow'>
//             <i class='fa fa-angle-left'></i>
//           </button>";

//     echo "<button class='blog_arrow blog_arrow-right' aria-label='right arrow'>
//             <i class='fa fa-angle-right'></i>
//           </button>";

//     echo "</div>";
//     echo "</section>";

// } else {

//     echo "No blogs found.";
// }

// $conn->close();

?>

<?php
$current_page = basename($_SERVER['REQUEST_URI']);

if($current_page != 'thankyou' && $current_page != 'thankyou.php'){
?>
<section class="contact-cta" id="contact-cta" aria-labelledby="contact-cta-heading">
    <div class="container">
        <h2 id="contact-cta-heading" class="text-center">Connect with our team</h2>

        <!-- Top cards: Sales vs Careers -->
        <div class="cards">
            <!-- Business & Service Inquiries -->
            <article class="cta_card" aria-labelledby="sales-heading">
                <header class="card__header">
                    <div class="cta_badge">For Business &amp; Service Inquiries</div>
                    <h3 class="card__title" id="sales-heading">Sales Team</h3>
                    <p class="card__subtitle">Project quotes, partnerships, implementation</p>
                </header>

                <address class="card__body">
                    <div class="card__body_head">
                        <a class="contact-line" href="mailto:hello@sisgain.ae"
                            aria-label="Email sales at hello@sisgain.ae">
                            <span class="icon" aria-hidden="true">
                                <!-- mail icon -->
                                <svg viewBox="0 0 24 24" width="18" height="18" role="img">
                                    <path
                                        d="M4 6h16a2 2 0 0 1 2 2v.3l-10 6.25L2 8.3V8a2 2 0 0 1 2-2zm0 4.25 8 5 8-5V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"
                                        fill="currentColor"></path>
                                </svg>
                            </span>
                            hello@sisgain.ae
                        </a>


                        <a class="contact-line" href="tel:+971 568485757" aria-label="Email sales at sales@sisgain.ae">
                            <span class="icon" aria-hidden="true">
                                <!-- mail icon -->
                                <img loading="lazy" class="lazyload"
                                    src="https://sisgain.com/assets/images/icons/uae_flag.webp" height="30" width="30"
                                    alt="UAE Flag" title="UAE">
                            </span>
                            +971 56-848-5757
                        </a>
                    </div>



                </address>
                <span style="color: red; font-size:11px; font-style: italic;" class=" text-center">For business and
                    project inquiries only.
                    Job or career-related queries sent here will be automatically rejected.
                </span>
            </article>

            <!-- Careers & Job Applications -->
            <article class="cta_card" aria-labelledby="careers-heading">
                <header class="card__header">
                    <div class="cta_badge badge--alt">For Career, Job Application &amp; Verification</div>
                    <h3 class="card__title" id="careers-heading">HR &amp; Talent</h3>
                    <p class="card__subtitle">Open roles, referrals, campus hiring</p>
                </header>

                <address class="card__body">
                    <div class="card__body_head">
                        <a class="contact-line" href="mailto:hr@sisgain.ae" aria-label="Email HR at hr@sisgain.com">
                            <span class="icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="18" height="18" role="img">
                                    <path
                                        d="M4 6h16a2 2 0 0 1 2 2v.3l-10 6.25L2 8.3V8a2 2 0 0 1 2-2zm0 4.25 8 5 8-5V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"
                                        fill="currentColor"></path>
                                </svg>
                            </span>
                            hr@sisgain.ae
                        </a>


                    </div>
                </address>
            </article>
        </div>


    </div>
</section>
<?php } ?>
<style>
    /* cta */
    :root {
        --accent: #0e82fd;
        --accent-2: #0bbfa6;
        --ink: #0b1220;
        --muted: #5b667a;
        --bg: #0b1020;
        --card: #0f1630;
        --ring: rgba(14, 130, 253, 0.25);
        --radius: 18px;
    }

    .contact-cta {
        color: #fff;
        background: #000;
        padding: 2rem 0;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
    }

    .contact-cta h2,
    .contact-cta h4 {
        text-transform: capitalize;
        font-weight: 600;
        font-size: 2.5rem;
        margin-bottom: 2rem;
        font-weight: 600;
        color: #fff;
    }

    /* Cards */
    .cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: clamp(1rem, 2vw, 1.25rem);
    }

    .cta_card {
        background: radial-gradient(22.19% 95.72% at 77.81% 50%,
                #102338 0%,
                #161e29 100%);
        border-color: #fff;
        border-radius: var(--radius);
        padding: clamp(1rem, 2.4vw, 1.5rem);

        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        border: 1px solid rgba(14, 130, 253, 0.35);
    }

    .cta_card:hover {
        transform: translateY(-2px);
        border-color: rgba(14, 130, 253, 0.35);
        box-shadow: rgba(17, 12, 46, 0.15) 0px 48px 100px 0px;
    }

    .cta_badge {
        display: inline-block;
        font-size: 15px;
        letter-spacing: 0.3px;
        background: rgba(14, 130, 253, 0.15);
        color: #fff;
        border: 1px solid rgba(14, 130, 253, 0.35);
        border-radius: 999px;
        padding: 0.35rem 0.7rem;
        margin-bottom: 0.6rem;
    }

    .badge--alt {
        background: rgba(11, 191, 166, 0.15);
        color: #fff;
        border-color: rgba(11, 191, 166, 0.35);
    }

    .card__title {
        margin: 0.1rem 0 0.25rem;
        font-size: 1rem;
        font-weight: 600;
    }

    .card__subtitle {
        margin: 0 0 0.9rem;
        color: #fff;
        font-size: 14px;
    }

    .card__body {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        font-style: normal;
    }

    .card__body_head {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .contact-line {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.4rem 1rem;
        border: 1px solid #969696;
        border-radius: 20px;
        text-decoration: none;
        color: #fff;
        transition: background 0.2s ease, border-color 0.2s ease;
        word-break: break-word;
    }

    .contact-line:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: var(--accent);
    }

    .contact-line .icon {
        display: grid;
        place-items: center;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(14, 130, 253, 0.18);
        color: #fff;
        flex: 0 0 28px;
    }

    @media only screen and (max-width: 500px) {
        .card__body_head {
            display: grid;
        }

        .card__body_head a {
            margin-bottom: 10px;
        }

        .cards {
            display: inline;
        }

        .cta_card {
            margin-top: 1.5rem;
        }

        .cta_badge {
            text-align: center;
        }

        .contact-cta {
            padding: 0;
        }

        .contact-cta h2,
        .contact-cta h4 {
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }
    }

    /* cta modal */
</style>
<footer>
    <div class="footer_1st">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <img loading="lazy" data-src="assets/images/home/white-logo.webp" src="https://sisgain.ae/assets/images/home/white-logo.webp" width="180" height="45" alt="sisgain logo">
                    <p>As a leading IT services and solutions firm in UAE, we provide scalable Digital Transformation to Startups, SMBs, and enterprises worldwide. We're dedicated to assisting...</p>
                </div>
                <div class="col-lg-3">
                    <div class="flag_loc">
                        <img loading="lazy" data-src="assets/images/home/hq-uae.svg" src="https://sisgain.ae/assets/images/home/hq-uae.svg" width="150" height="100" alt="UAE-address">
                        <h6>Dubai - UAE</h6>
                        <p> DUQE FREEZONE Quarter Deck, Queen Elizabeth 2, Mina Rashid, Dubai, UAE</p>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="flag_loc">
                        <img loading="lazy" data-src="assets/images/home/canadaAddress.svg" src="https://sisgain.ae/assets/images/home/canadaAddress.svg" width="150" height="100" alt="Canada-address">
                        <h6> Canada</h6>
                        <p> 100 Consilium Pl Suite 200, Scarborough, ON M1H 3E3, Canada
                        </p>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="flag_loc">
                        <img loading="lazy" data-src="assets/images/home/hq-india.svg" src="https://sisgain.ae/assets/images/home/hq-india.svg" width="150" height="100" alt="India-address">
                        <h6>Noida - India</h6>
                        <p> C-109, Sector 2, Noida, Uttar Pradesh 201301 India</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="footer_2nd">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <h6>Company
                        <span class="footer-sep"></span>
                    </h6>

                    <ul>
                        <li><a href="" data-toggle="modal" data-target="#form_modal">Free Quote</a></li>
                        <li><a href="https://sisgain.ae/about">Who We Are</a></li>
                        <li><a href="" data-toggle="modal" data-target="#form_modal">Career</a></li>
                        <li><a href="https://sisgain.ae/contact">Contact Us</a></li>
                        <li><a href="" data-toggle="modal" data-target="#form_modal">Case Study</a></li>
                        <li><a href="https://sisgain.ae/blogs">Blogs</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6>Development Services
                        <span class="footer-sep"></span>
                    </h6>
                    <ul>
                        <li><a href="https://sisgain.ae/mobile-app-development">Mobile App Development </a></li>
                        <li><a href="https://sisgain.ae/web-development">Web Development </a></li>
                        <li><a href="https://sisgain.ae/software-development">Software Development</a></li>
                        <li><a href="https://sisgain.ae/mobile-app-development">iOS App Development</a></li>
                        <li><a href="https://sisgain.ae/mobile-app-development">Android App Development</a></li>
                        <li><a href="https://sisgain.ae/mobile-app-development">Native App Development</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6>Our Specialization
                        <span class="footer-sep"></span>
                    </h6>
                    <ul>
                        <li> <a href="https://sisgain.ae/hospital-management-system">Hospital Management
                                System</a></li>
                        <li> <a href="https://sisgain.ae/telemedicine">Telemedicine App Development</a></li>
                        <li> <a href="https://sisgain.ae/remote-patient-monitoring">Remote Patient
                                Monitoring </a></li>
                        <li> <a href="https://sisgain.ae/restaurant-pos-systems">Restaurant POS Systems</a></li>
                        <li> <a href="https://sisgain.ae/fitness-app-development">Fitness App
                                Development</a></li>
                        <li> <a href="https://sisgain.ae/ott-app-development">OTT App Development</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6>Contact Us
                        <span class="footer-sep"></span>
                    </h6>
                    <ul>
                        <li><span><i class="fa fa-envelope"></i></span><a href="mailto:hello@sisgain.ae"> hello@sisgain.ae </a></li>
                        <li>
                            <span><img loading="lazy" data-src="assets/images/home/dubai-flag.svg" src="https://sisgain.ae/assets/images/home/dubai-flag.svg" width="18" height="10" alt="dubai flag"></span>
                            <a href="tel:+971568485757">+971 56-848-5757</a>
                        </li>

                        <li> <span><i class="fa fa-map-marker fa-lg"></i></span>
                            <p>DUQE FREEZONE Quarter Deck, Queen Elizabeth 2, Mina Rashid, Dubai, UAE </p>
                        </li>
                    </ul>

                    <h6>Follow Us on
                        <span class="footer-sep" style="margin: 5px 0px 10px;"></span>
                    </h6>
                    <div class="foot_social_network">


                        <a href="https://www.facebook.com/SISGAIN" target="_blank">
                            <img loading="lazy" data-src="assets/images/home/at_facebook.svg" src="https://sisgain.ae/assets/images/home/at_facebook.svg" width="30" height="30" alt="Facebook Icon">
                        </a>
                        <a href="https://twitter.com/spectrum1995" target="_blank">
                            <img loading="lazy" data-src="assets/images/home/at_twitter.svg" src="https://sisgain.ae/assets/images/home/at_twitter.svg" width="30" height="30" alt="Twitter Icon">
                        </a>
                        <a href="https://www.linkedin.com/company/sisgain/" target="_blank">
                            <img loading="lazy" data-src="assets/images/home/at_linkedin.svg" src="https://sisgain.ae/assets/images/home/at_linkedin.svg" width="30" height="30" alt="LinkedIn Icon">
                        </a>

                        <a href="https://www.instagram.com/sisgainofficial" target="_blank">
                            <img loading="lazy" data-src="assets/images/home/at_instagram.svg" src="https://sisgain.ae/assets/images/home/at_instagram.svg" width="30" height="30" alt="Instagram Icon">
                        </a>
                        <a href="https://www.youtube.com/@SISGAIN" target="_blank">
                            <img loading="lazy" data-src="assets/images/home/at_youtube.svg" src="https://sisgain.ae/assets/images/home/at_youtube.svg" width="30" height="30" alt="YouTube Icon">
                        </a>


                    </div>
                </div>
            </div>

            <div class="foot_btm_uper"> </div>

            <div class="row justify-content-between">
                <div class="col-lg-6 text-white">
                    <p class="my-0">©
                        2026 <a class="text-white" href="https://sisgain.ae/">SISGAIN</a> | All rights
                        reserved
                    </p>
                </div>
                <div class="col-lg-6 text-white">
                    <p class="mr-0 text-end">
                        <a href="https://sisgain.ae/terms-condition" class="text-white">Terms & Conditions</a> • <a href="https://sisgain.ae/privacy-policy" class="text-white">Privacy
                            Policy
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>




<!-- techonolgoy filter tab -->
<script>
    function openTechnology(evt4, TechName) {
        var l, technology_tabcontent, technology_tablinks;
        technology_tabcontent = document.getElementsByClassName("technology_tabcontent");
        for (l = 0; l < technology_tabcontent.length; l++) {
            technology_tabcontent[l].style.display = "none";
        }
        technology_tablinks = document.getElementsByClassName("technology_tablinks");
        for (l = 0; l < technology_tablinks.length; l++) {
            technology_tablinks[l].className = technology_tablinks[l].className.replace(" active", "");
        }
        document.getElementById(TechName).style.display = "block";
        evt4.currentTarget.className += " active";
    }

    // Get the element with id="defaultOpen" and click on it
    document.getElementById("technologyOpen").click();
</script>
<!-- techonolgoy filter tab end -->

<script>
		const track = document.querySelector('.slider-casestudies');
		let slides = document.querySelectorAll('.caseStudiesSliderBox');

		let index = 0;
		let slidesToShow = window.innerWidth <= 768 ? 1 : 2;
		let autoSlideInterval;

		// SET WIDTH CORRECTLY
		function updateSlider() {
			slidesToShow = window.innerWidth <= 768 ? 1 : 2;

			slides = document.querySelectorAll('.caseStudiesSliderBox');

			const slideWidth = 100 / slidesToShow;

			slides.forEach(slide => {
				slide.style.minWidth = `${slideWidth}%`;
			});

			moveSlide();
		}

		// MOVE SLIDE
		function moveSlide() {
			const slideWidth = 100 / slidesToShow;
			track.style.transform = `translateX(-${index * slideWidth}%)`;
		}

		// NEXT SLIDE
		function nextSlide() {
			index++;

			// LOOP FIX (NO BLANK)
			if (index >= slides.length / 2) {
				index = 0;
			}

			moveSlide();
		}

		// PREV SLIDE
		function prevSlide() {
			index--;

			if (index < 0) {
				index = (slides.length / 2) - 1;
			}

			moveSlide();
		}

		// BUTTON EVENTS
		document.querySelector('.caseStudieRightArrow').addEventListener('click', nextSlide);
		document.querySelector('.caseStudiesLeftArrow').addEventListener('click', prevSlide);

		// AUTO SLIDE
		function startAutoSlide() {
			autoSlideInterval = setInterval(nextSlide, 3000);
		}

		function stopAutoSlide() {
			clearInterval(autoSlideInterval);
		}

		// HOVER PAUSE
		track.addEventListener('mouseenter', stopAutoSlide);
		track.addEventListener('mouseleave', startAutoSlide);

		// INIT
		updateSlider();
		startAutoSlide();
		window.addEventListener('resize', updateSlider);
	</script>
	
<!-- case studies slider end -->

<script>
    window.addEventListener('load', function() {
        setTimeout(function() {
            // Load reCAPTCHA script after the same delay
            var recaptchaScript = document.createElement('script');
            recaptchaScript.src = 'https://www.google.com/recaptcha/api.js';
            document.head.appendChild(recaptchaScript);
        }, 3000);
    });
</script>

<script>
    var recaptcha_response = '';

    function modalformnnq() {
        if (recaptcha_response.length == 0) {
            var captchaElements = document.getElementsByClassName("captchaRequired");
            for (var i = 0; i < captchaElements.length; i++) {
                captchaElements[i].innerHTML = "Captcha is mandatory";
            }
            return false;
        } else {
            $('.buttonhide').hide();
            $('.buttonshow').show();
            return true;
        }
    }

    function verifyCaptcha(token) {
        recaptcha_response = token;
        document.getElementById('g-recaptcha-error').innerHTML = '';
    }
</script>




<!-- blog slider  -->
<script>
    const blogSliderTrack = document.querySelector('.blog_slider-track');
    const blogSlides = document.querySelectorAll('.blog_slide');
    const blogBtnLeft = document.querySelector('.blog_arrow-left');
    const blogBtnRight = document.querySelector('.blog_arrow-right');

    let blogIndex = 0;
    let blogSlidesToShow = 3; // Default number of visible slides
    let blogTotalSlides = blogSlides.length - blogSlidesToShow;

    function updateBlogSlidesToShow() {
        if (window.innerWidth <= 768) { // Mobile view threshold (768px or less)
            blogSlidesToShow = 1;
        } else {
            blogSlidesToShow = 3;
        }
        blogTotalSlides = blogSlides.length - blogSlidesToShow;
        moveBlogSlide(blogIndex); // Adjust the position when the number of visible slides changes
    }

    function moveBlogSlide(index) {
        blogSliderTrack.style.transform = `translateX(-${index * 100 / blogSlidesToShow}%)`;
    }

    blogBtnRight.addEventListener('click', () => {
        blogIndex = Math.min(blogIndex + 1, blogTotalSlides); // Don't go beyond the last slide
        moveBlogSlide(blogIndex);
    });

    blogBtnLeft.addEventListener('click', () => {
        blogIndex = Math.max(blogIndex - 1, 0); // Don't go before the first slide
        moveBlogSlide(blogIndex);
    });

    // Auto-slide functionality
    let blogAutoSlideInterval;

    function startBlogAutoSlide() {
        blogAutoSlideInterval = setInterval(() => {
            if (blogIndex < blogTotalSlides) {
                blogBtnRight.click(); // Move to the next slide
            } else {
                blogIndex = 0; // Reset to the first slide
                moveBlogSlide(blogIndex);
            }
        }, 10000); // Slide every 3 seconds
    }

    function stopBlogAutoSlide() {
        clearInterval(blogAutoSlideInterval);
    }

    // Start auto-slide on load
    // startBlogAutoSlide();

    // Pause on hover, resume on mouse leave
    blogSlides.forEach(slide => {
        slide.addEventListener('mouseenter', stopBlogAutoSlide);
        slide.addEventListener('mouseleave', startBlogAutoSlide);
    });

    // Update the number of visible slides on load and resize
    updateBlogSlidesToShow();
    window.addEventListener('resize', updateBlogSlidesToShow);
</script>
<!-- blog slider end -->




<script>
    const countryCodes = [{
            code: '+1',
            name: 'US/CA'
        },
        {
            code: '+7',
            name: 'RU'
        },
        {
            code: '+20',
            name: 'EG'
        },
        {
            code: '+27',
            name: 'ZA'
        },
        {
            code: '+30',
            name: 'GR'
        },
        {
            code: '+31',
            name: 'NL'
        },
        {
            code: '+32',
            name: 'BE'
        },
        {
            code: '+33',
            name: 'FR'
        },
        {
            code: '+34',
            name: 'ES'
        },
        {
            code: '+36',
            name: 'HU'
        },
        {
            code: '+39',
            name: 'IT'
        },
        {
            code: '+40',
            name: 'RO'
        },
        {
            code: '+41',
            name: 'CH'
        },
        {
            code: '+43',
            name: 'AT'
        },
        {
            code: '+44',
            name: 'GB'
        },
        {
            code: '+45',
            name: 'DK'
        },
        {
            code: '+46',
            name: 'SE'
        },
        {
            code: '+47',
            name: 'NO'
        },
        {
            code: '+48',
            name: 'PL'
        },
        {
            code: '+49',
            name: 'DE'
        },
        {
            code: '+51',
            name: 'PE'
        },
        {
            code: '+52',
            name: 'MX'
        },
        {
            code: '+53',
            name: 'CU'
        },
        {
            code: '+54',
            name: 'AR'
        },
        {
            code: '+55',
            name: 'BR'
        },
        {
            code: '+56',
            name: 'CL'
        },
        {
            code: '+57',
            name: 'CO'
        },
        {
            code: '+58',
            name: 'VE'
        },
        {
            code: '+60',
            name: 'MY'
        },
        {
            code: '+61',
            name: 'AU'
        },
        {
            code: '+62',
            name: 'ID'
        },
        {
            code: '+63',
            name: 'PH'
        },
        {
            code: '+64',
            name: 'NZ'
        },
        {
            code: '+65',
            name: 'SG'
        },
        {
            code: '+66',
            name: 'TH'
        },
        {
            code: '+81',
            name: 'JP'
        },
        {
            code: '+82',
            name: 'KR'
        },
        {
            code: '+84',
            name: 'VN'
        },
        {
            code: '+86',
            name: 'CN'
        },
        {
            code: '+90',
            name: 'TR'
        },
        {
            code: '+91',
            name: 'IN'
        },
        {
            code: '+92',
            name: 'PK'
        },
        {
            code: '+93',
            name: 'AF'
        },
        {
            code: '+94',
            name: 'LK'
        },
        {
            code: '+95',
            name: 'MM'
        },
        {
            code: '+98',
            name: 'IR'
        },

        // GCC Countries
        {
            code: '+971',
            name: 'AE'
        },
        {
            code: '+966',
            name: 'SA'
        }, // KSA Added
        {
            code: '+974',
            name: 'QA'
        },
        {
            code: '+973',
            name: 'BH'
        },
        {
            code: '+965',
            name: 'KW'
        },
        {
            code: '+968',
            name: 'OM'
        },

        // Middle East
        {
            code: '+961',
            name: 'LB'
        },
        {
            code: '+962',
            name: 'JO'
        },
        {
            code: '+963',
            name: 'SY'
        },
        {
            code: '+964',
            name: 'IQ'
        },
        {
            code: '+970',
            name: 'PS'
        },
        {
            code: '+972',
            name: 'IL'
        },
        {
            code: '+967',
            name: 'YE'
        },

        // Africa
        {
            code: '+211',
            name: 'SS'
        },
        {
            code: '+212',
            name: 'MA'
        },
        {
            code: '+213',
            name: 'DZ'
        },
        {
            code: '+216',
            name: 'TN'
        },
        {
            code: '+218',
            name: 'LY'
        },
        {
            code: '+220',
            name: 'GM'
        },
        {
            code: '+221',
            name: 'SN'
        },
        {
            code: '+222',
            name: 'MR'
        },
        {
            code: '+223',
            name: 'ML'
        },
        {
            code: '+224',
            name: 'GN'
        },
        {
            code: '+225',
            name: 'CI'
        },
        {
            code: '+226',
            name: 'BF'
        },
        {
            code: '+227',
            name: 'NE'
        },
        {
            code: '+228',
            name: 'TG'
        },
        {
            code: '+229',
            name: 'BJ'
        },
        {
            code: '+230',
            name: 'MU'
        },
        {
            code: '+231',
            name: 'LR'
        },
        {
            code: '+232',
            name: 'SL'
        },
        {
            code: '+233',
            name: 'GH'
        },
        {
            code: '+234',
            name: 'NG'
        },
        {
            code: '+235',
            name: 'TD'
        },
        {
            code: '+236',
            name: 'CF'
        },
        {
            code: '+237',
            name: 'CM'
        },
        {
            code: '+238',
            name: 'CV'
        },
        {
            code: '+239',
            name: 'ST'
        },
        {
            code: '+240',
            name: 'GQ'
        },
        {
            code: '+241',
            name: 'GA'
        },
        {
            code: '+242',
            name: 'CG'
        },
        {
            code: '+243',
            name: 'CD'
        },
        {
            code: '+244',
            name: 'AO'
        },
        {
            code: '+245',
            name: 'GW'
        },
        {
            code: '+248',
            name: 'SC'
        },
        {
            code: '+249',
            name: 'SD'
        },
        {
            code: '+250',
            name: 'RW'
        },
        {
            code: '+251',
            name: 'ET'
        },
        {
            code: '+252',
            name: 'SO'
        },
        {
            code: '+253',
            name: 'DJ'
        },
        {
            code: '+254',
            name: 'KE'
        },
        {
            code: '+255',
            name: 'TZ'
        },
        {
            code: '+256',
            name: 'UG'
        },
        {
            code: '+257',
            name: 'BI'
        },
        {
            code: '+258',
            name: 'MZ'
        },
        {
            code: '+260',
            name: 'ZM'
        },
        {
            code: '+261',
            name: 'MG'
        },
        {
            code: '+263',
            name: 'ZW'
        },
        {
            code: '+264',
            name: 'NA'
        },
        {
            code: '+265',
            name: 'MW'
        },
        {
            code: '+266',
            name: 'LS'
        },
        {
            code: '+267',
            name: 'BW'
        },
        {
            code: '+268',
            name: 'SZ'
        },
        {
            code: '+269',
            name: 'KM'
        },

        // Europe (Remaining)
        {
            code: '+352',
            name: 'LU'
        },
        {
            code: '+353',
            name: 'IE'
        },
        {
            code: '+354',
            name: 'IS'
        },
        {
            code: '+355',
            name: 'AL'
        },
        {
            code: '+356',
            name: 'MT'
        },
        {
            code: '+357',
            name: 'CY'
        },
        {
            code: '+358',
            name: 'FI'
        },
        {
            code: '+359',
            name: 'BG'
        },
        {
            code: '+370',
            name: 'LT'
        },
        {
            code: '+371',
            name: 'LV'
        },
        {
            code: '+372',
            name: 'EE'
        },
        {
            code: '+373',
            name: 'MD'
        },
        {
            code: '+374',
            name: 'AM'
        },
        {
            code: '+375',
            name: 'BY'
        },
        {
            code: '+376',
            name: 'AD'
        },
        {
            code: '+377',
            name: 'MC'
        },
        {
            code: '+378',
            name: 'SM'
        },
        {
            code: '+380',
            name: 'UA'
        },
        {
            code: '+381',
            name: 'RS'
        },
        {
            code: '+382',
            name: 'ME'
        },
        {
            code: '+383',
            name: 'XK'
        },
        {
            code: '+385',
            name: 'HR'
        },
        {
            code: '+386',
            name: 'SI'
        },
        {
            code: '+387',
            name: 'BA'
        },
        {
            code: '+389',
            name: 'MK'
        },
        {
            code: '+420',
            name: 'CZ'
        },
        {
            code: '+421',
            name: 'SK'
        },
        {
            code: '+423',
            name: 'LI'
        }
    ];

    // Select all elements with the class "countrycode"
    /*    const selectElements = document.querySelectorAll('.countrycode');

        // Loop through each select element and populate it with the country codes
        selectElements.forEach(selectElement => {
            countryCodes.forEach(country => {
                const option = new Option(`${country.name} (${country.code})`, country.code);
                selectElement.add(option);
            });
            selectElement.value = '+91';
        });*/


    const selectElements = document.querySelectorAll('.countrycode');

    // Populate dropdowns
    selectElements.forEach(selectElement => {
        countryCodes.forEach(country => {
            const option = new Option(`${country.name} (${country.code})`, country.code);
            selectElement.add(option);
        });
    });

    // Function to set country code
    function setCountryCode(countryCode) {
        const match = countryCodes.find(c => c.name === countryCode);
        selectElements.forEach(selectElement => {
            selectElement.value = match ? match.code : '+91';
        });
    }

    // Detect country by IP location
    fetch('https://ipapi.co/json/')
        .then(response => response.json())
        .then(data => {
            const countryCode = data.country_code; // e.g., "IN" for India
            setCountryCode(countryCode);
        })
        .catch(error => {
            console.log('Geolocation failed, using fallback');
            // Fallback to India
            setCountryCode('IN');
        });
</script>