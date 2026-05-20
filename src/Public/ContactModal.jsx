import React, { useState, useEffect } from "react";
import { ToastContainer, toast } from "react-toastify";
import "react-toastify/dist/ReactToastify.css";

const ContactModal = ({ isOpen, onClose }) => {
  // Form state
  const [name, setName] = useState("");
  const [email, setEmail] = useState("");
  const [selectedCountryCode, setSelectedCountryCode] = useState("");
  const [phoneNumber, setPhoneNumber] = useState("");
  const [budget, setBudget] = useState("");
  const [servicePreference, setServicePreference] = useState("");
  const [message, setMessage] = useState("");
  const [isSubmitting, setIsSubmitting] = useState(false);

  // Country codes list
  const countryCodes = [
    { code: "+971", name: "AE" },
    { code: "+91", name: "IN" },
    { code: "+1", name: "US" },
    { code: "+20", name: "EG" },
    { code: "+212", name: "MA" },
    { code: "+213", name: "DZ" },
    { code: "+216", name: "TN" },
    { code: "+218", name: "LY" },
    { code: "+220", name: "GM" },
    { code: "+221", name: "SN" },
    { code: "+222", name: "MR" },
    { code: "+223", name: "ML" },
    { code: "+224", name: "GN" },
    { code: "+225", name: "CI" },
    { code: "+226", name: "BF" },
    { code: "+227", name: "NE" },
    { code: "+228", name: "TG" },
    { code: "+229", name: "BJ" },
    { code: "+230", name: "MU" },
    { code: "+231", name: "LR" },
    { code: "+232", name: "SL" },
    { code: "+233", name: "GH" },
    { code: "+234", name: "NG" },
    { code: "+235", name: "TD" },
    { code: "+236", name: "CF" },
    { code: "+237", name: "CM" },
    { code: "+238", name: "CV" },
    { code: "+239", name: "ST" },
    { code: "+240", name: "GQ" },
    { code: "+241", name: "GA" },
    { code: "+242", name: "CG" },
    { code: "+243", name: "CD" },
    { code: "+244", name: "AO" },
    { code: "+245", name: "GW" },
    { code: "+246", name: "IO" },
    { code: "+248", name: "SC" },
    { code: "+249", name: "SD" },
    { code: "+250", name: "RW" },
    { code: "+251", name: "ET" },
    { code: "+252", name: "SO" },
    { code: "+253", name: "DJ" },
    { code: "+254", name: "KE" },
    { code: "+255", name: "TZ" },
    { code: "+256", name: "UG" },
    { code: "+257", name: "BI" },
    { code: "+258", name: "MZ" },
    { code: "+260", name: "ZM" },
    { code: "+261", name: "MG" },
    { code: "+262", name: "RE/TF" },
    { code: "+263", name: "ZW" },
    { code: "+264", name: "NA" },
    { code: "+265", name: "MW" },
    { code: "+266", name: "LS" },
    { code: "+267", name: "BW" },
    { code: "+268", name: "SZ" },
    { code: "+269", name: "KM" },
    { code: "+27", name: "ZA" },
    { code: "+290", name: "SH" },
    { code: "+291", name: "ER" },
    { code: "+297", name: "AW" },
    { code: "+298", name: "FO" },
    { code: "+299", name: "GL" },
    { code: "+30", name: "GR" },
    { code: "+31", name: "NL" },
    { code: "+32", name: "BE" },
    { code: "+33", name: "FR" },
    { code: "+34", name: "ES" },
    { code: "+36", name: "HU" },
    { code: "+39", name: "IT" },
    { code: "+40", name: "RO" },
    { code: "+41", name: "CH" },
    { code: "+43", name: "AT" },
    { code: "+44", name: "GB" },
    { code: "+45", name: "DK" },
    { code: "+46", name: "SE" },
    { code: "+47", name: "NO" },
    { code: "+48", name: "PL" },
    { code: "+49", name: "DE" },
    { code: "+51", name: "PE" },
    { code: "+52", name: "MX" },
    { code: "+53", name: "CU" },
    { code: "+54", name: "AR" },
    { code: "+55", name: "BR" },
    { code: "+56", name: "CL" },
    { code: "+57", name: "CO" },
    { code: "+58", name: "VE" },
    { code: "+60", name: "MY" },
    { code: "+61", name: "AU" },
    { code: "+62", name: "ID" },
    { code: "+63", name: "PH" },
    { code: "+64", name: "NZ" },
    { code: "+65", name: "SG" },
    { code: "+66", name: "TH" },
    { code: "+81", name: "JP" },
    { code: "+82", name: "KR" },
    { code: "+84", name: "VN" },
    { code: "+86", name: "CN" },
    { code: "+90", name: "TR" },
    { code: "+92", name: "PK" },
    { code: "+93", name: "AF" },
    { code: "+94", name: "LK" },
    { code: "+95", name: "MM" },
    { code: "+98", name: "IR" },
    { code: "+211", name: "SS" },
    { code: "+377", name: "MC" },
    { code: "+378", name: "SM" },
    { code: "+380", name: "UA" },
    { code: "+381", name: "RS" },
    { code: "+382", name: "ME" },
    { code: "+383", name: "XK" },
    { code: "+385", name: "HR" },
    { code: "+386", name: "SI" },
    { code: "+387", name: "BA" },
    { code: "+389", name: "MK" },
    { code: "+420", name: "CZ" },
    { code: "+421", name: "SK" },
    { code: "+423", name: "LI" },
  ];

  // Initialize carousel when modal opens
  useEffect(() => {
    if (isOpen && window.$ && window.$.fn.carousel) {
      window.$("#demo").carousel({
        interval: 3000,
        pause: true,
        wrap: true,
      });
    }
  }, [isOpen]);

  // Handle escape key to close modal
  useEffect(() => {
    const handleEsc = (e) => {
      if (e.key === 'Escape' && isOpen) {
        onClose();
      }
    };
    window.addEventListener('keydown', handleEsc);
    return () => window.removeEventListener('keydown', handleEsc);
  }, [isOpen, onClose]);

  // Prevent body scroll when modal is open
  useEffect(() => {
    if (isOpen) {
      document.body.style.overflow = 'hidden';
    } else {
      document.body.style.overflow = 'unset';
    }
    return () => {
      document.body.style.overflow = 'unset';
    };
  }, [isOpen]);

  const handleSubmit = (event) => {
    event.preventDefault();

    // Validation
    if (!name) {
      toast.error("Please provide your name.");
      return;
    }
    if (!email) {
      toast.error("Please provide your email.");
      return;
    }
    if (!selectedCountryCode) {
      toast.error("Please select your country code.");
      return;
    }
    if (!phoneNumber) {
      toast.error("Please provide your phone number.");
      return;
    }
    if (!budget) {
      toast.error("Please select your budget.");
      return;
    }
    if (!servicePreference) {
      toast.error("Please select a service.");
      return;
    }

    setIsSubmitting(true);

    const getFriendlyPageName = (url) => {
      const basePath = new URL(url).pathname
        .replace(/^\//, "")
        .replace(/[-]/g, " ")
        .replace(/\b\w/g, (char) => char.toUpperCase());

      const urlHash = new URL(url).hash.replace(/^#/, "");

      if (urlHash) {
        const formattedHashName = urlHash
          .replace(/[-]/g, " ")
          .replace(/\b\w/g, (char) => char.toUpperCase());
        return formattedHashName || basePath || "Home";
      }

      return basePath || "Home";
    };

    const pageFriendlyName = getFriendlyPageName(window.location.href);

    const formData = {
      name: name,
      email: email,
      countryCode: selectedCountryCode,
      number: phoneNumber,
      budget: budget,
      prefer: servicePreference,
      query: message,
      pageName: pageFriendlyName,
    };

    fetch("https://blogbackend.sisgain.com/api/send-email", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(formData),
    })
      .then((response) => response.json())
      .then((data) => {
        toast.success("Form submitted successfully");
        // Reset form
        setName("");
        setEmail("");
        setSelectedCountryCode("+971");
        setPhoneNumber("");
        setBudget("");
        setServicePreference("");
        setMessage("");
        setIsSubmitting(false);
        
        setTimeout(() => {
          onClose();
        }, 2000);
      })
      .catch((error) => {
        console.error("Error:", error);
        toast.error("Something went wrong. Please try again.");
        setIsSubmitting(false);
      });
  };

  if (!isOpen) return null;

  return (
    <>
      <ToastContainer />
      <div
        className="modal fade show form_modal"
        style={{ 
          display: "block", 
          backgroundColor: "rgba(0,0,0,0.5)",
          position: "fixed",
          top: 0,
          left: 0,
          width: "100%",
          height: "100%",
          zIndex: 99999,
          overflowY: "auto"
        }}
        tabIndex="-1"
        role="dialog"
        onClick={(e) => {
          if (e.target === e.currentTarget) onClose();
        }}
      >
        <div
          className="modal-dialog modal-dialog-centered"
          style={{ maxWidth: "1000px", margin: "50px auto" }}
        >
          <div className="modal-content">
            <div className="modal-header" style={{ borderBottom: "none", padding: "15px" }}>
              <button
                type="button"
                className="close close_common"
                onClick={onClose}
               
              >
                ✕
              </button>
            </div>
            <div className="modal-body" style={{ padding: "0 20px 20px 20px" }}>
              <div className="container">
                <div className="row">
                  <div className="col-lg-5" style={{ padding: "0" }}>
                    <div className="modalbg">
                      <h4>Giving your vision a smooth transition to reality</h4>
                      <p>
                        Smoothly transition your vision into reality by
                        setting clear goals, taking actionable steps, and
                        staying adaptable—turning ideas into tangible
                        outcomes with persistence and a focused approach.
                      </p>
                      <div
                        id="demo"
                        className="carousel slide"
                        data-ride="carousel"
                        data-interval="3000"
                      >
                        <div className="carousel-inner">
                          <div className="carousel-item active">
                            <img
                              loading="lazy"
                              src="https://sisgain.ae/assets/images/pos_modal_slider.webp"
                              style={{ width: "100%", height: "auto" }}
                              alt="pos slider"
                            />
                          </div>
                          <div className="carousel-item">
                            <img
                              loading="lazy"
                              src="https://sisgain.ae/assets/images/hms_modal_slider.webp"
                              alt="hms slider"
                            />
                          </div>
                          <div className="carousel-item">
                            <img
                              loading="lazy"
                              src="https://sisgain.ae/assets/images/telemedicine_modal_slider.webp"
                              alt="telemedicine slider"
                            />
                          </div>
                          <div className="carousel-item">
                            <img
                              loading="lazy"
                              src="https://sisgain.ae/assets/images/rpm_modal_slider.webp"
                              alt="RPM slider"
                            />
                          </div>
                          <div className="carousel-item">
                            <img
                              loading="lazy"
                              src="https://sisgain.ae/assets/images/ott_modal_slider.webp"
                              alt="OTT slider"
                            />
                          </div>
                          <div className="carousel-item">
                            <img
                              loading="lazy"
                              src="https://sisgain.ae/assets/images/fitness_modal_slider.webp"
                              alt="Fitness slider"
                            />
                          </div>
                        </div>
                        <a
                          className="carousel-control-prev"
                          href="#demo"
                          role="button"
                          data-slide="prev"
                        >
                          <span className="" aria-hidden="true"></span>
                          <span className="sr-only">Previous</span>
                        </a>
                        <a
                          className="carousel-control-next"
                          href="#demo"
                          role="button"
                          data-slide="next"
                        >
                          <span className="" aria-hidden="true"></span>
                          <span className="sr-only">Next</span>
                        </a>
                      </div>
                    </div>
                  </div>
                  <div className="col-lg-7">
                    <form onSubmit={handleSubmit} className="modal_form2">
                      <div className="form-group">
                        <input
                          type="text"
                          className="form-control"
                          name="name"
                          placeholder="Name*"
                          value={name}
                          onChange={(e) => setName(e.target.value)}
                        />
                      </div>
                      <div className="form-group">
                        <input
                          type="email"
                          className="form-control"
                          name="email"
                          placeholder="Email*"
                          value={email}
                          onChange={(e) => setEmail(e.target.value)}
                        />
                      </div>

                      <div className="form-group d-flex">
                        <select
                          name="countrycode"
                          className="countrycode"
                          style={{
                            borderRadius: "30px 0px 0px 30px",
                            padding: "0px 10px",
                            width: "120px"
                          }}
                          value={selectedCountryCode}
                          onChange={(e) => setSelectedCountryCode(e.target.value)}
                        >
                          <option value="+971">AE (+971)</option>
                          {countryCodes.map((country) => (
                            <option key={country.code} value={country.code}>
                              {country.name} ({country.code})
                            </option>
                          ))}
                        </select>
                        <input
                          style={{ borderRadius: "0px 30px 30px 0px", flex: 1 }}
                          type="tel"
                          className="form-control"
                          name="number"
                          placeholder="Contact Number*"
                          value={phoneNumber}
                          onChange={(e) => setPhoneNumber(e.target.value)}
                        />
                      </div>

                      <div className="form-group">
                        <select
                          className="form-control"
                          name="budget"
                          value={budget}
                          onChange={(e) => setBudget(e.target.value)}
                        >
                          <option value="">Budget*</option>
                          <option value="Below AED 30K">Below AED 30K</option>
                          <option value="AED 30K - AED 50K">AED 30K - AED 50K</option>
                          <option value="AED 50K - AED 100K">AED 50K - AED 100K</option>
                          <option value="AED 100K and more">AED 100K and more</option>
                        </select>
                      </div>

                      <div className="form-group">
                        <select
                          className="form-control"
                          name="prefer"
                          value={servicePreference}
                          onChange={(e) => setServicePreference(e.target.value)}
                        >
                          <option value="">I prefer to*</option>
                          <option value="Healthcare Solutions">Healthcare Solutions</option>
                          <option value="Telehealth/RPM Solutions">Telehealth/RPM Solutions</option>
                          <option value="POS Software Solutions - SaleSpot">POS Software Solutions - <strong>SaleSpot</strong></option>
                          <option value="OTT Solutions">OTT Solutions</option>
                          <option value="Fitness Solutions">Fitness Solutions</option>
                          <option value="Other Web & Mobile App Development">Other Web & Mobile App Development</option>
                          <option value="Team Extension">Team Extension</option>
                        </select>
                      </div>

                      <div className="form-group">
                        <textarea
                          className="form-control"
                          rows="3"
                          name="query"
                          placeholder="Message"
                          value={message}
                          onChange={(e) => setMessage(e.target.value)}
                        />
                      </div>

                      <button
                        type="submit"
                        className="buttonhide"
                        disabled={isSubmitting}
                        style={{
                          background: "#1b5ef7",
                          color: "#fff",
                          padding: "12px 30px",
                          border: "none",
                          borderRadius: "30px",
                          cursor: "pointer",
                          width: "100%"
                        }}
                      >
                        {isSubmitting ? "Processing..." : "Submit"}
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
};

export default ContactModal;