import React from "react";
import AlternateEmailIcon from "@mui/icons-material/AlternateEmail";
import BusinessIcon from "@mui/icons-material/Business";
import { Link } from "react-router-dom";
import CollectChat from "./CollectChat";

const Footer = () => {
  return (
    <>
      <div class="footer_1st">
        <div class="container">
          <div class="row">
            <div class="col-lg-3">
              <Link to="https://sisgain.ae" target="_blank">
                {" "}
                <img
                  loading="lazy"
                  data-src="https://sisgain.ae/assets/images/home/white-logo.webp"
                  src="https://sisgain.ae/assets/images/home/white-logo.webp"
                  width="180"
                  height="45"
                  alt="sisgain logo"
                />
              </Link>
              <p>
                As a leading IT services and solutions firm in UAE, we provide
                scalable Digital Transformation to Startups, SMBs, and
                enterprises worldwide. We're dedicated to assisting...
              </p>
            </div>
            <div class="col-lg-3">
              <div class="flag_loc">
                <img
                  loading="lazy"
                  data-src="https://sisgain.ae/assets/images/home/hq-uae.svg"
                  src="https://sisgain.ae/assets/images/home/hq-uae.svg"
                  width="150"
                  height="100"
                  alt="UAE-address"
                />
                <h6>Dubai - UAE</h6>
                <p>
                  {" "}
                  DUQE FREEZONE Quarter Deck, Queen Elizabeth 2, Mina Rashid,
                  Dubai, UAE
                </p>
              </div>
            </div>

            <div class="col-lg-3">
              <div class="flag_loc">
                <img
                  loading="lazy"
                  data-src="https://sisgain.ae/assets/images/home/canadaAddress.svg"
                  src="https://sisgain.ae/assets/images/home/canadaAddress.svg"
                  width="150"
                  height="100"
                  alt="Canada-address"
                />
                <h6> Canada</h6>
                <p>
                  {" "}
                  100 Consilium Pl Suite 200, Scarborough, ON M1H 3E3, Canada
                </p>
              </div>
            </div>

            <div class="col-lg-3">
              <div class="flag_loc">
                <img
                  loading="lazy"
                  data-src="https://sisgain.ae/assets/images/home/hq-india.svg"
                  src="https://sisgain.ae/assets/images/home/hq-india.svg"
                  width="150"
                  height="100"
                  alt="India-address"
                />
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
              <h6>
                Company
                <span class="footer-sep"></span>
              </h6>

              <ul>
                <li>
                  <a href="" data-toggle="modal" data-target="#form_modal">
                    Free Quote
                  </a>
                </li>
                <li>
                  <a href="https://sisgain.ae/about">Who We Are</a>
                </li>
                <li>
                  <a href="" data-toggle="modal" data-target="#form_modal">
                    Career
                  </a>
                </li>
                <li>
                  <a href="https://sisgain.ae/contact">Contact Us</a>
                </li>
                <li>
                  <a href="" data-toggle="modal" data-target="#form_modal">
                    Case Study
                  </a>
                </li>
                <li>
                  <a href="https://sisgain.ae/blogs">Blogs</a>
                </li>
              </ul>
            </div>

            <div class="col-lg-3">
              <h6>
                Development Services
                <span class="footer-sep"></span>
              </h6>
              <ul>
                <li>
                  <a href="https://sisgain.ae/mobile-app-development">
                    Mobile App Development{" "}
                  </a>
                </li>
                <li>
                  <a href="https://sisgain.ae/web-development">
                    Web Development{" "}
                  </a>
                </li>
                <li>
                  <a href="https://sisgain.ae/software-development">
                    Software Development
                  </a>
                </li>
                <li>
                  <a href="https://sisgain.ae/mobile-app-development">
                    iOS App Development
                  </a>
                </li>
                <li>
                  <a href="https://sisgain.ae/mobile-app-development">
                    Android App Development
                  </a>
                </li>
                <li>
                  <a href="https://sisgain.ae/mobile-app-development">
                    Native App Development
                  </a>
                </li>
              </ul>
            </div>

            <div class="col-lg-3">
              <h6>
                Our Specialization
                <span class="footer-sep"></span>
              </h6>
              <ul>
                <li>
                  {" "}
                  <a href="https://sisgain.ae/hospital-management-system">
                    Hospital Management System
                  </a>
                </li>
                <li>
                  {" "}
                  <a href="https://sisgain.ae/telemedicine">
                    Telemedicine App Development
                  </a>
                </li>
                <li>
                  {" "}
                  <a href="https://sisgain.ae/remote-patient-monitoring">
                    Remote Patient Monitoring{" "}
                  </a>
                </li>
                <li>
                  {" "}
                  <a href="https://sisgain.ae/pos-software-development">
                    POS Software Development
                  </a>
                </li>
                <li>
                  {" "}
                  <a href="https://sisgain.ae/fitness-app-development">
                    Fitness App Development
                  </a>
                </li>
                <li>
                  {" "}
                  <a href="https://sisgain.ae/ott-app-development">
                    OTT App Development
                  </a>
                </li>
              </ul>
            </div>

            <div class="col-lg-3">
              <h6>
                Contact Us
                <span class="footer-sep"></span>
              </h6>
              <ul>
                <li>
                  <span>
                    <AlternateEmailIcon />
                  </span>
                  <a href="mailto:hello@sisgain.ae"> hello@sisgain.ae </a>
                </li>
                <li>
                  {" "}
                  <span>
                    <img
                      loading="lazy"
                      data-src="assets/images/home/dubai-flag.svg"
                      src="https://sisgain.ae/assets/images/home/dubai-flag.svg"
                      width="18"
                      height="10"
                      alt="dubai flag"
                    />
                  </span>{" "}
                  <a href="tel:+971 568485757">+971 56-848-5757 </a>
                </li>

                <li>
                  {" "}
                  <span>
                    <BusinessIcon />
                  </span>
                  <p>
                    DUQE FREEZONE Quarter Deck, Queen Elizabeth 2, Mina Rashid,
                    Dubai, UAE{" "}
                  </p>
                </li>
              </ul>

              <h6>
                Follow Us on
                <span
                  class="footer-sep"
                  style={{ margin: "5px 0px 10px" }}
                ></span>
              </h6>
              <div class="foot_social_network">
                <a href="https://www.facebook.com/SISGAIN" target="_blank">
                  <img
                    loading="lazy"
                    data-src="https://sisgain.ae/assets/images/home/at_facebook.svg"
                    src="https://sisgain.ae/assets/images/home/at_facebook.svg"
                    width="30"
                    height="30"
                    alt="Facebook Icon"
                  />
                </a>
                <a href="https://twitter.com/spectrum1995" target="_blank">
                  <img
                    loading="lazy"
                    data-src="https://sisgain.ae/assets/images/home/at_twitter.svg"
                    src="https://sisgain.ae/assets/images/home/at_twitter.svg"
                    width="30"
                    height="30"
                    alt="Twitter Icon"
                  />
                </a>
                <a
                  href="https://www.linkedin.com/company/sisgain/"
                  target="_blank"
                >
                  <img
                    loading="lazy"
                    data-src="https://sisgain.ae/assets/images/home/at_linkedin.svg"
                    src="https://sisgain.ae/assets/images/home/at_linkedin.svg"
                    width="30"
                    height="30"
                    alt="LinkedIn Icon"
                  />
                </a>

                <a
                  href="https://www.instagram.com/sisgain_thinknew/"
                  target="_blank"
                >
                  <img
                    loading="lazy"
                    data-src="https://sisgain.ae/assets/images/home/at_instagram.svg"
                    src="https://sisgain.ae/assets/images/home/at_instagram.svg"
                    width="30"
                    height="30"
                    alt="Instagram Icon"
                  />
                </a>
                <a href="https://www.youtube.com/@SISGAIN" target="_blank">
                  <img
                    loading="lazy"
                    data-src="https://sisgain.ae/assets/images/home/at_youtube.svg"
                    src="https://sisgain.ae/assets/images/home/at_youtube.svg"
                    width="30"
                    height="30"
                    alt="YouTube Icon"
                  />
                </a>
              </div>
            </div>
          </div>

          <div class="foot_btm_uper"> </div>

          <div class="row justify-content-between">
            <div class="col-lg-6 text-white">
              <p class="my-0">
                © 2026
                <a class="text-white" href="https://sisgain.ae/">
                  {" "}
                  SISGAIN
                </a>{" "}
                • All rights reserved
              </p>
            </div>
            <div class="col-lg-6 text-white">
              <p class="mr-0 text-end">
                <a href="https://sisgain.ae/terms-condition" class="text-white">
                  Term & Condition
                </a>{" "}
                •{" "}
                <a href="https://sisgain.ae/privacy-policy" class="text-white">
                  Privacy Policy
                </a>
              </p>
            </div>
          </div>
        </div>
      </div>
      <CollectChat />
    </>
  );
};

export default Footer;
