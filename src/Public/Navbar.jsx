import React, { useState, useEffect, useRef, useCallback } from "react";
import "./Navbar.css"; // We'll extract the CSS into this file
import ContactModal from "./ContactModal";
const Navbar = () => {
  const [showMegaMenu, setShowMegaMenu] = useState(false);
  const [showMegaMenu2, setShowMegaMenu2] = useState(false);
  const [activeTab, setActiveTab] = useState("A");
  const [industryactiveTab, setindustryactiveTab] = useState("industry");

  // Modal state - only this is needed in navbar
  const [isModalOpen, setIsModalOpen] = useState(false);

  const openTab = (tabId) => {
    setActiveTab(tabId);
    setindustryactiveTab(tabId);
  };

  // Modal functions
  const openModal = () => setIsModalOpen(true);
  const closeModal = () => setIsModalOpen(false);

  // State Management
  const [isScrolled, setIsScrolled] = useState(false);
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const [isSvcOpen, setIsSvcOpen] = useState(false);
  const [isIndOpen, setIsIndOpen] = useState(false);
  const [openAccordion, setOpenAccordion] = useState(null);

  // Refs
  const svcTimeout = useRef(null);
  const indTimeout = useRef(null);
  const svcItemRef = useRef(null);
  const indItemRef = useRef(null);
  const megaWrapRef = useRef(null);
  const indWrapRef = useRef(null);
  const navbarRef = useRef(null);

  // Helper to get dynamic top offset for dropdowns
  const getOffsetTop = useCallback(() => {
    const strip = document.querySelector(".cta-strip");
    const nav = navbarRef.current;
    const stripH = strip ? strip.offsetHeight : 0;
    const navH = nav ? nav.offsetHeight : 0;
    return stripH + navH - 2;
  }, []);

  const updateDropdownPosition = useCallback(() => {
    const offset = getOffsetTop();
    if (megaWrapRef.current) megaWrapRef.current.style.top = `${offset}px`;
    if (indWrapRef.current) indWrapRef.current.style.top = `${offset}px`;
  }, [getOffsetTop]);

  // Scroll listener for navbar background
  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 10);
      if (window.innerWidth > 992) {
        // On desktop, keep dropdowns position updated
        updateDropdownPosition();
      }
    };
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, [updateDropdownPosition]);

  // Resize listener
  useEffect(() => {
    const handleResize = () => {
      updateDropdownPosition();
      // On resize, close mobile menus if screen becomes large
      if (window.innerWidth > 992) {
        setIsMenuOpen(false);
        document.body.classList.remove("menu-open");
        setIsSvcOpen(false);
        setIsIndOpen(false);
      }
    };
    window.addEventListener("resize", handleResize);
    return () => window.removeEventListener("resize", handleResize);
  }, [updateDropdownPosition]);

  // Cleanup timeouts
  useEffect(() => {
    return () => {
      if (svcTimeout.current) clearTimeout(svcTimeout.current);
      if (indTimeout.current) clearTimeout(indTimeout.current);
    };
  }, []);

  // Toggle mobile menu
  const toggleMob = () => {
    setIsMenuOpen(!isMenuOpen);
    document.body.classList.toggle("menu-open");
  };

  // Mobile toggle for Services
  const toggleMenu = () => {
    if (window.innerWidth > 992) return;
    if (isIndOpen) {
      setIsIndOpen(false);
    }
    setIsSvcOpen(!isSvcOpen);
  };

  // Mobile toggle for Industries
  const toggleIndustries = () => {
    if (window.innerWidth > 992) return;
    if (isSvcOpen) {
      setIsSvcOpen(false);
    }
    setIsIndOpen(!isIndOpen);
  };

  // Desktop hover handlers for Services
  //   const openSvc = () => {
  //     if (window.innerWidth <= 992) return;
  //     if (svcTimeout.current) clearTimeout(svcTimeout.current);
  //     setIsSvcOpen(true);
  //   };

  //   const closeSvc = () => {
  //     if (window.innerWidth <= 992) return;
  //     svcTimeout.current = setTimeout(() => {
  //       setIsSvcOpen(false);
  //     }, 200);
  //   };

  //   // Desktop hover handlers for Industries
  //   const openInd = () => {
  //     if (window.innerWidth <= 992) return;
  //     if (indTimeout.current) clearTimeout(indTimeout.current);
  //     setIsIndOpen(true);
  //   };

  //   const closeInd = () => {
  //     if (window.innerWidth <= 992) return;
  //     indTimeout.current = setTimeout(() => {
  //       setIsIndOpen(false);
  //     }, 200);
  //   };

  // ===== FIXED: Desktop hover handlers for Services =====
  const openSvc = () => {
    if (window.innerWidth <= 992) return;
    if (svcTimeout.current) clearTimeout(svcTimeout.current);
    setIsSvcOpen(true);
  };

  const closeSvc = () => {
    if (window.innerWidth <= 992) return;
    // Don't close immediately, wait to see if we're moving to the dropdown
    svcTimeout.current = setTimeout(() => {
      // Check if mouse is over the dropdown or the button before closing
      const megaWrap = megaWrapRef.current;
      const svcBtn = document.getElementById("svcBtn");
      const hoveredElement = document.querySelector(":hover");

      // If mouse is still over dropdown or button, don't close
      if (
        megaWrap &&
        hoveredElement &&
        (megaWrap.contains(hoveredElement) ||
          (svcBtn && svcBtn.contains(hoveredElement)))
      ) {
        return;
      }
      setIsSvcOpen(false);
    }, 150);
  };

  // ===== FIXED: Desktop hover handlers for Industries =====
  const openInd = () => {
    if (window.innerWidth <= 992) return;
    if (indTimeout.current) clearTimeout(indTimeout.current);
    setIsIndOpen(true);
  };

  const closeInd = () => {
    if (window.innerWidth <= 992) return;
    indTimeout.current = setTimeout(() => {
      // Check if mouse is over the dropdown or the button before closing
      const indWrap = indWrapRef.current;
      const indBtn = document.getElementById("indBtn");
      const hoveredElement = document.querySelector(":hover");

      // If mouse is still over dropdown or button, don't close
      if (
        indWrap &&
        hoveredElement &&
        (indWrap.contains(hoveredElement) ||
          (indBtn && indBtn.contains(hoveredElement)))
      ) {
        return;
      }
      setIsIndOpen(false);
    }, 150);
  };
  // Mobile accordion toggle
  const toggleAcc = (index) => {
    if (openAccordion === index) {
      setOpenAccordion(null);
    } else {
      setOpenAccordion(index);
      // Scroll into view after a short delay
      setTimeout(() => {
        const trigger = document.getElementById(`mob-trigger-${index}`);
        if (trigger)
          trigger.scrollIntoView({ behavior: "smooth", block: "start" });
      }, 100);
    }
  };

  // Handle modal trigger (assuming Bootstrap or similar modal)
  const handleModalOpen = (e, targetModal) => {
    e.preventDefault();
    // Close mobile menu if open
    if (isMenuOpen) {
      setIsMenuOpen(false);
      document.body.classList.remove("menu-open");
    }
    // Trigger modal (using jQuery if available, or you can implement your own modal logic)
    if (window.$ && targetModal) {
      setTimeout(() => {
        window.$(targetModal).modal("show");
      }, 200);
    }
  };

  // Click outside for mobile
  useEffect(() => {
    const handleClickOutside = (e) => {
      if (window.innerWidth > 992) return;
      // Services dropdown
      const svcBtn = document.getElementById("svcBtn");
      if (
        isSvcOpen &&
        megaWrapRef.current &&
        !megaWrapRef.current.contains(e.target) &&
        svcBtn &&
        !svcBtn.contains(e.target)
      ) {
        setIsSvcOpen(false);
      }
      // Industries dropdown
      const indBtn = document.getElementById("indBtn");
      if (
        isIndOpen &&
        indWrapRef.current &&
        !indWrapRef.current.contains(e.target) &&
        indBtn &&
        !indBtn.contains(e.target)
      ) {
        setIsIndOpen(false);
      }
    };
    document.addEventListener("click", handleClickOutside);
    return () => document.removeEventListener("click", handleClickOutside);
  }, [isSvcOpen, isIndOpen]);

  // Accordion data for mobile menu
  const serviceCategories = [
    {
      title: "AI & Intelligent Solutions",
      links: [
        { text: "AI Software Development", modal: true },
        { text: "Generative AI Development", modal: true },
        { text: "AI Chatbot & Virtual Assistant Development", modal: true },
        { text: "AI Agents / Copilot Development", modal: true },
        { text: "RAG Solutions", modal: true },
        { text: "AI Automation & Workflow Solutions", modal: true },
        { text: "Machine Learning Solutions", modal: true },
        { text: "NLP Solutions", modal: true },
        { text: "Computer Vision Solutions", modal: true },
        { text: "Multimodal AI Development", modal: true },
      ],
    },
    {
      title: "Infrastructure & Cloud",
      links: [
        { text: "Infrastructure Management Services", modal: true },
        { text: "Cloud Architecture & Infrastructure Services", modal: true },
        { text: "Cloud Managed Services", modal: true },
        { text: "Cloud Migration & Modernization", modal: true },
        { text: "FinOps Services", modal: true },
        { text: "Kubernetes & Containerization Services", modal: true },
        { text: "Serverless Architecture Development", modal: true },
        { text: "Platform Engineering", modal: true },
      ],
    },
    {
      title: "Emerging Technologies",
      links: [
        { text: "IoT Development", modal: true, href: null },
        {
          text: "AR/VR Development",
          href: "https://sisgain.ae/ar-vr-app-development-in-uae",
        },
        {
          text: "Blockchain Development",
          href: "https://sisgain.ae/blockchain-app-development-in-uae",
        },
        { text: "Digital Workplace Solutions", modal: true },
        { text: "ITSM Solutions", modal: true },
        { text: "Super App Development", modal: true },
      ],
    },
    {
      title: "Cybersecurity & Security Services",
      links: [
        { text: "Cybersecurity Services", modal: true },
        { text: "Cloud Security Services", modal: true },
        { text: "SOC Services", modal: true },
        { text: "IT Risk & Compliance", modal: true },
        { text: "Zero Trust Security", modal: true },
        { text: "IAM", modal: true },
        { text: "Endpoint Security", modal: true },
      ],
    },
    {
      title: "Healthcare Software",
      links: [
        {
          text: "Telemedicine App Development",
          href: "https://sisgain.ae/telemedicine",
        },
        {
          text: "Telehealth Solutions",
          href: "https://sisgain.ae/telehealth-app-software-development-in-uae",
        },
        {
          text: "Remote Patient Monitoring",
          href: "https://sisgain.ae/remote-patient-monitoring",
        },
        {
          text: "Hospital Management Systems",
          href: "https://sisgain.ae/hospital-management-system",
        },
        {
          text: "EHR / EMR / PHR",
          href: "https://sisgain.ae/ehr-emr-phr-software-development-in-uae",
        },
        {
          text: "HL7 & FHIR Integration",
          href: "https://sisgain.ae/hl7-integration-solutions-in-uae",
        },
        {
          text: "HIE",
          href: "https://sisgain.ae/health-information-exchange-in-uae",
        },
        {
          text: "ePrescription",
          href: "https://sisgain.ae/erx-software-development-in-uae",
        },
        { text: "Revenue Cycle Management (RCM)", modal: true },
      ],
    },
    {
      title: "Digital Transformation & Modernization",
      links: [
        {
          text: "Digital Transformation Services",
          href: "https://sisgain.ae/digital-transformation-services-in-uae",
        },
        { text: "Cloud Transformation Services", modal: true },
        { text: "Application Modernization", modal: true },
        { text: "Legacy System Modernization", modal: true },
        { text: "Application Migration", modal: true },
        { text: "Business Process Automation", modal: true },
        { text: "Enterprise Workflow Automation", modal: true },
      ],
    },
    {
      title: "Consulting Services",
      links: [
        { text: "Technology Consulting", modal: true },
        { text: "IT Consulting", href: "https://sisgain.ae/it-consulting" },
        { text: "Software Development Consulting", modal: true },
        { text: "Mobile App Consulting", modal: true },
        {
          text: "Fintech Consulting Services",
          href: "https://sisgain.ae/finance",
        },
        { text: "AI Consulting", modal: true },
        { text: "Cloud Consulting", modal: true },
      ],
    },
    {
      title: "Enterprise & Product Engineering",
      links: [
        {
          text: "Software Development",
          href: "https://sisgain.ae/software-development-company",
        },
        { text: "SaaS Development", modal: true },
        { text: "End-to-End Product Engineering", modal: true },
        { text: "Software Integration", modal: true },
        { text: "API Development", modal: true },
        { text: "Digital Product Management", modal: true },
        { text: "DevOps", href: "https://sisgain.ae/cloud-and-devops" },
      ],
    },
    {
      title: "Application Development",
      links: [
        {
          text: "Mobile App Development",
          href: "https://sisgain.ae/mobile-app-development",
        },
        { text: "Cross-Platform Development", modal: true },
        {
          text: "Web App Development",
          href: "https://sisgain.ae/web-application-developement",
        },
        { text: "PWA Development", modal: true },
        { text: "E-commerce Development", modal: true },
        { text: "CRM Development", modal: true },
        { text: "ERP Development", modal: true },
        {
          text: "OTT App Development",
          href: "https://sisgain.ae/ott-app-development",
        },
      ],
    },
    {
      title: "UI/UX & Design",
      links: [
        { text: "UI/UX Design", modal: true },
        { text: "Product Design", modal: true },
        { text: "Mobile-First Design", modal: true },
        { text: "Design Systems", modal: true },
        { text: "UX Research & Testing", modal: true },
      ],
    },
    {
      title: "Outsourcing & Engagement Models",
      links: [
        { text: "Software Development Outsourcing", modal: true },
        {
          text: "Offshore Development",
          href: "https://sisgain.ae/offshore-development-center-in-uae",
        },
        { text: "Dedicated Development Teams", modal: true },
        { text: "White Label Development", modal: true },
      ],
    },
    {
      title: "Quality Assurance & Support",
      links: [
        { text: "QA & Testing", href: "https://sisgain.ae/quality-testing" },
        { text: "Automation Testing", modal: true },
        { text: "Performance Testing", modal: true },
        { text: "AI-Powered Monitoring & Observability", modal: true },
        { text: "Support & Maintenance", modal: true },
      ],
    },
  ];

  const industryCategories = {
    core: [
      { text: "Healthcare", href: "https://sisgain.ae/healthcare" },
      { text: "Fintech", href: "https://sisgain.ae/finance" },
      { text: "Aviation", href: "https://sisgain.ae/aviation" },
      { text: "Real Estate", href: "https://sisgain.ae/real-estate" },
      { text: "Logistics", href: "https://sisgain.ae/transportation" },
      { text: "Gaming", href: "https://sisgain.ae/gaming" },
      { text: "Food & Beverages", href: "https://sisgain.ae/food-beverage" },
      { text: "Fitness", href: "https://sisgain.ae/fitness-app-development" },
      { text: "Travel", modal: true },
      { text: "eCommerce", modal: true },
      { text: "Government Sector", modal: true },
      { text: "Mining", modal: true },
    ],
    more: [
      {
        text: "Media & Entertainment",
        href: "https://sisgain.ae/media-entertainment",
      },
      { text: "Hospitality", href: "https://sisgain.ae/hospitality-travel" },
      { text: "Education", href: "https://sisgain.ae/e-learning" },
      {
        text: "Telecommunications",
        href: "https://sisgain.ae/telecommunications",
      },
      { text: "Sports", href: "https://sisgain.ae/sports" },
      { text: "Retail", href: "https://sisgain.ae/retail" },
      { text: "Agribusiness", modal: true },
      { text: "Utilities", modal: true },
    ],
  };

  // Render link helper for menu items (handles modal or regular href)
  const renderLink = (item, className, onClickHandler = null) => {
    if (item.modal) {
      return (
        <a href="#" className={className} onClick={openModal}>
          {item.text}
        </a>
      );
    } else if (item.href) {
      return (
        <a href={item.href} className={className}>
          {item.text}
        </a>
      );
    }
    return null;
  };

  return (
    <>
      {/* Scrolling Marquee */}
      <div className="marquee-wrapper">
        <div className="marquee-track">
          <span className="marquee-item">
            17 Years of Software Expertise — 2500+ Happy Clients | Across 25+
            Industries.{" "}
            <a
              href="https://sisgain.ae/portfolio"
              target="_blank"
              rel="noopener noreferrer"
            >
              EXPLORE NOW!
            </a>
          </span>
          <span className="marquee-dot"></span>
          <span className="marquee-item">
            17 Years of Software Expertise — 2500+ Happy Clients | Across 25+
            Industries.
          </span>
          <span className="marquee-dot"></span>
          <span className="marquee-item">
            <a
              href="https://sisgain.ae/portfolio"
              target="_blank"
              rel="noopener noreferrer"
            >
              EXPLORE NOW!
            </a>
          </span>
          <span className="marquee-dot"></span>
          <span className="marquee-item">
            17 Years of Software Expertise — 2500+ Happy Clients | Across 25+
            Industries.
          </span>
          <span className="marquee-dot"></span>
          {/* Duplicate for seamless loop */}
          <span className="marquee-item">
            17 Years of Software Expertise — 2500+ Happy Clients | Across 25+
            Industries.{" "}
            <a
              href="https://sisgain.ae/portfolio"
              target="_blank"
              rel="noopener noreferrer"
            >
              EXPLORE NOW!
            </a>
          </span>
          <span className="marquee-dot"></span>
          <span className="marquee-item">
            17 Years of Software Expertise — 2500+ Happy Clients | Across 25+
            Industries .
          </span>
          <span className="marquee-dot"></span>
          <span className="marquee-item">
            <a
              href="https://sisgain.ae/portfolio"
              target="_blank"
              rel="noopener noreferrer"
            >
              EXPLORE NOW!
            </a>
          </span>
          <span className="marquee-dot"></span>
          <span className="marquee-item">
            17 Years of Software Expertise — 2500+ Happy Clients | Across 25+
            Industries.
          </span>
          <span className="marquee-dot"></span>
        </div>
      </div>
      <ContactModal isOpen={isModalOpen} onClose={closeModal} />

      {/* Navbar */}
      <nav ref={navbarRef} className={`navbar ${isScrolled ? "scrolled" : ""}`}>
        <a href="https://sisgain.ae/" className="logo">
          <img
            className="logo-color"
            loading="lazy"
            src="https://sisgain.com/assets/images/logo.webp"
            alt="Sisgain Logo"
          />
        </a>
        <ul className="nav-links">
          {/* Services Nav Item */}
          <li
            ref={svcItemRef}
            className={`nav-item ${isSvcOpen ? "open" : ""}`}
            onMouseEnter={openSvc}
            onMouseLeave={closeSvc}
          >
            <button className="nav-btn" id="svcBtn" onClick={toggleMenu}>
              Services
              <svg
                className="chev"
                width="11"
                height="11"
                viewBox="0 0 12 12"
                fill="none"
                stroke="currentColor"
                strokeWidth="2.2"
                strokeLinecap="round"
              >
                <polyline points="2 4 6 8 10 4" />
              </svg>
            </button>
          </li>

          {/* Industries Nav Item */}
          <li
            ref={indItemRef}
            className={`nav-item ${isIndOpen ? "open" : ""}`}
            onMouseEnter={openInd}
            onMouseLeave={closeInd}
          >
            <button className="nav-btn" id="indBtn" onClick={toggleIndustries}>
              Industries
              <svg
                className="chev"
                width="11"
                height="11"
                viewBox="0 0 12 12"
                fill="none"
                stroke="currentColor"
                strokeWidth="2.2"
                strokeLinecap="round"
              >
                <polyline points="2 4 6 8 10 4" />
              </svg>
            </button>
          </li>
          <li className="nav-item">
            <a href="https://sisgain.ae/portfolio/" className="nav-btn">
              Portfolio
            </a>
          </li>
          <li className="nav-item">
            <a href="https://sisgain.ae/about" className="nav-btn">
              About
            </a>
          </li>
          <li className="nav-item">
            <a href="https://sisgain.ae/contact" className="nav-btn">
              Contact
            </a>
          </li>
          <li className="nav-item">
            <a href="https://sisgain.ae/blogs/" className="nav-btn">
              Blog
            </a>
          </li>
        </ul>
        <div className="nav-actions">
          <a
            href="https://wa.me/971568485757?text=Hi, I want to know more about your services."
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Contact us on WhatsApp"
            className="btn-whatsapp-pulse2"
          >
            <img
              loading="lazy"
              src="https://sisgain.com/assets/images/WhatsApp.svg.webp"
              alt="whatsapp icon"
            />
          </a>
          <button
            data-toggle="modal"
            data-target="#form_modal"
            className="btn-primary"
            onClick={openModal}
          >
            Get a Quote
          </button>
        </div>
        <button
          className={`hamburger ${isMenuOpen ? "open" : ""}`}
          id="ham"
          onClick={toggleMob}
        >
          <span></span>
          <span></span>
          <span></span>
        </button>
      </nav>

      {/* Mega Menu - Services */}
      <div
        ref={megaWrapRef}
        className={`mega-wrap ${isSvcOpen ? "visible" : ""}`}
        style={{ top: "auto" }}
        onMouseEnter={openSvc}
        onMouseLeave={closeSvc}
      >
        <div className="mega-inner">
          <div className="mm-topbar">
            <div className="mm-topbar-title">Our Services</div>
            <div className="mm-topbar-right">
              <div className="mm-topbar-stat">
                <span className="mm-topbar-stat-num">500+</span>
                <span className="mm-topbar-stat-lbl">Projects Delivered</span>
              </div>
              <div className="mm-topbar-divider"></div>
              <div className="mm-topbar-stat">
                <span className="mm-topbar-stat-num">40+</span>
                <span className="mm-topbar-stat-lbl">Countries Served</span>
              </div>
              <div className="mm-topbar-divider"></div>
              <div className="mm-topbar-stat">
                <span className="mm-topbar-stat-num">200+</span>
                <span className="mm-topbar-stat-lbl">Expert Developers</span>
              </div>
              <div className="mm-topbar-divider"></div>
              <div className="mm-topbar-stat">
                <span className="mm-topbar-stat-num">98%</span>
                <span className="mm-topbar-stat-lbl">Client Satisfaction</span>
              </div>
            </div>
          </div>
          <div className="mm-scroll">
            <div className="mm-grid">
              {/* Column 1 */}
              <div className="mm-col">
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>AI &amp;
                    Intelligent Solutions
                  </div>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    AI Software Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Generative AI Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    AI Chatbot &amp; Virtual Assistant
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    AI Agents / Copilot Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    RAG Solutions
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    AI Automation &amp; Workflow Solutions
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Machine Learning Solutions
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    NLP Solutions
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Computer Vision Solutions
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Multimodal AI Development
                  </a>
                </div>
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>Enterprise &amp;
                    Product Engineering
                  </div>
                  <a
                    href="https://sisgain.ae/software-development-company"
                    className="mm-svc-link"
                  >
                    Software Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    SaaS Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    End-to-End Product Engineering
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Software Integration
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    API Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Digital Product Management
                  </a>
                  <a
                    href="https://sisgain.ae/cloud-and-devops"
                    className="mm-svc-link"
                  >
                    DevOps
                  </a>
                </div>
              </div>
              {/* Column 2 */}
              <div className="mm-col">
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>Infrastructure
                    &amp; Cloud
                  </div>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Infrastructure Management Services
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Cloud Architecture &amp; Infrastructure
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Cloud Managed Services
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Cloud Migration &amp; Modernization
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    FinOps Services
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Kubernetes &amp; Containerization
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Serverless Architecture Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Platform Engineering
                  </a>
                </div>
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>Cybersecurity
                    &amp; Security Services
                  </div>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Cybersecurity Services
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Cloud Security Services
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    SOC Services
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    IT Risk &amp; Compliance
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Zero Trust Security
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Identity &amp; Access Management (IAM)
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Endpoint Security
                  </a>
                </div>
              </div>
              {/* Column 3 */}
              <div className="mm-col">
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>Application
                    Development
                  </div>
                  <a
                    href="https://sisgain.ae/mobile-app-development"
                    className="mm-svc-link"
                  >
                    Mobile App Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Cross-Platform Development
                  </a>
                  <a
                    href="https://sisgain.ae/web-application-developement"
                    className="mm-svc-link"
                  >
                    Web App Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    PWA Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    E-commerce Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    CRM Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    ERP Development
                  </a>
                  <a
                    href="https://sisgain.ae/ott-app-development"
                    className="mm-svc-link"
                  >
                    OTT App Development
                  </a>
                </div>
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>Healthcare
                    Software
                  </div>
                  <a
                    href="https://sisgain.ae/healthcare"
                    className="mm-svc-link"
                  >
                    Healthcare Software
                  </a>
                  <a
                    href="https://sisgain.ae/telemedicine"
                    className="mm-svc-link"
                  >
                    Telemedicine App Development
                  </a>
                  <a
                    href="https://sisgain.ae/telehealth-app-software-development-in-uae"
                    className="mm-svc-link"
                  >
                    Telehealth Solutions
                  </a>
                  <a
                    href="https://sisgain.ae/remote-patient-monitoring"
                    className="mm-svc-link"
                  >
                    Remote Patient Monitoring
                  </a>
                  <a
                    href="https://sisgain.ae/hospital-management-system"
                    className="mm-svc-link"
                  >
                    Hospital Management Systems
                  </a>
                  <a
                    href="https://sisgain.ae/ehr-emr-phr-software-development-in-uae"
                    className="mm-svc-link"
                  >
                    EHR / EMR / PHR
                  </a>
                  <a
                    href="https://sisgain.ae/hl7-integration-solutions-in-uae"
                    className="mm-svc-link"
                  >
                    HL7 & FHIR Integration
                  </a>
                  <a
                    href="https://sisgain.ae/health-information-exchange-in-uae"
                    className="mm-svc-link"
                  >
                    HIE
                  </a>
                  <a
                    href="https://sisgain.ae/erx-software-development-in-uae"
                    className="mm-svc-link"
                  >
                    ePrescription
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Revenue Cycle Management (RCM)
                  </a>
                </div>
              </div>
              {/* Column 4 */}
              <div className="mm-col">
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>Emerging
                    Technologies
                  </div>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    IoT Development
                  </a>
                  <a
                    href="https://sisgain.ae/ar-vr-app-development-in-uae"
                    className="mm-svc-link"
                  >
                    AR/VR Development
                  </a>
                  <a
                    href="https://sisgain.ae/blockchain-app-development-in-uae"
                    className="mm-svc-link"
                  >
                    Blockchain Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Digital Workplace Solutions
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    ITSM Solutions
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Super App Development
                  </a>
                </div>
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>Consulting
                    Services
                  </div>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Technology Consulting
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    IT Consulting
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Software Development Consulting
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Mobile App Consulting
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Fintech Consulting
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    AI Consulting
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Cloud Consulting
                  </a>
                </div>
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>Outsourcing
                    &amp; Engagement
                  </div>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Software Development Outsourcing
                  </a>
                  <a
                    href="https://sisgain.ae/offshore-development-center-in-uae"
                    className="mm-svc-link"
                  >
                    Offshore Development
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Dedicated Development Teams
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    White Label Development
                  </a>
                </div>
              </div>
              {/* Column 5 */}
              <div className="mm-col">
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>Digital
                    Transformation
                  </div>
                  <a
                    href="https://sisgain.ae/digital-transformation-services-in-uae"
                    className="mm-svc-link"
                  >
                    Digital Transformation Services
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Cloud Transformation Services
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Application Modernization
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Legacy System Modernization
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Application Migration
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Business Process Automation
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Enterprise Workflow Automation
                  </a>
                </div>
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>UI/UX &amp;
                    Design
                  </div>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    UI/UX Design
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Product Design
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Mobile-First Design
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Design Systems
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    UX Research &amp; Testing
                  </a>
                </div>
                <div className="mm-section">
                  <div className="mm-cat-heading">
                    <span className="mm-cat-heading-dot"></span>QA &amp; Support
                  </div>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    QA & Testing
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Automation Testing
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Performance Testing
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    AI-Powered Monitoring & Observability
                  </a>
                  <a href="#" className="mm-svc-link" onClick={openModal}>
                    Support & Maintenance
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div className="mm-cta">
            <div className="mm-cta-left">
              <div className="mm-cta-text">
                Didn't find what you're looking for?{" "}
                <strong>
                  Let us know your needs, and we'll tailor a solution just for
                  you.
                </strong>
              </div>
            </div>
            <button
              data-toggle="modal"
              data-target="#form_modal"
              className="mm-cta-btn"
              onClick={openModal}
            >
              Schedule Free Consultations
            </button>
          </div>
        </div>
      </div>

      {/* Industries Dropdown */}
      <div
        ref={indWrapRef}
        className={`ind-wrap ${isIndOpen ? "visible" : ""}`}
        style={{ top: "auto" }}
        onMouseEnter={openInd}
        onMouseLeave={closeInd}
      >
        <div className="ind-inner">
          <div className="ind-body">
            <div className="ind-section">
              <div className="ind-section-lbl">Core Industries</div>
              <div className="ind-grid">
                {industryCategories.core.map((item, idx) => (
                  <a
                    key={`core-${idx}`}
                    href={item.href || "#"}
                    className="ind-link"
                    onClick={(e) => {
                      if (item.modal) {
                        e.preventDefault();
                        handleModalOpen(e, "#form_modal");
                      }
                    }}
                  >
                    <div className="ind-dot">
                      <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="2"
                        strokeLinecap="round"
                      >
                        {idx === 0 && <path d="M22 12h-4l-3 9L9 3l-3 9H2" />}
                        {idx === 1 && (
                          <>
                            <line x1="12" y1="1" x2="12" y2="23" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                          </>
                        )}
                        {idx === 2 && (
                          <>
                            <path d="M5 17H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v3" />
                            <rect x="9" y="11" width="14" height="10" rx="2" />
                          </>
                        )}
                        {idx === 3 && (
                          <>
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                          </>
                        )}
                        {idx === 4 && (
                          <>
                            <rect x="1" y="3" width="15" height="13" />
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                            <circle cx="5.5" cy="18.5" r="2.5" />
                            <circle cx="18.5" cy="18.5" r="2.5" />
                          </>
                        )}
                        {idx === 5 && (
                          <>
                            <rect x="2" y="3" width="20" height="14" rx="2" />
                            <path d="M8 21h8M12 17v4" />
                          </>
                        )}
                        {idx === 6 && (
                          <>
                            <path d="M18 8h1a4 4 0 0 1 0 8h-1" />
                            <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z" />
                            <line x1="6" y1="1" x2="6" y2="4" />
                            <line x1="10" y1="1" x2="10" y2="4" />
                            <line x1="14" y1="1" x2="14" y2="4" />
                          </>
                        )}
                        {idx === 7 && (
                          <>
                            <path d="M18 20V10" />
                            <path d="M12 20V4" />
                            <path d="M6 20v-6" />
                          </>
                        )}
                        {idx === 8 && <path d="M3 11l19-9-9 19-2-8-8-2z" />}
                        {idx === 9 && (
                          <>
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                          </>
                        )}
                        {idx === 10 && (
                          <>
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <path d="M9 22V12h6v10" />
                          </>
                        )}
                        {idx === 11 && (
                          <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        )}
                      </svg>
                    </div>
                    <span className="ind-lname">{item.text}</span>
                  </a>
                ))}
              </div>
            </div>
            <div className="ind-divider"></div>
            <div className="ind-section">
              <div className="ind-section-lbl">More Industries</div>
              <div className="ind-grid">
                {industryCategories.more.map((item, idx) => (
                  <a
                    key={`more-${idx}`}
                    href={item.href || "#"}
                    className="ind-link"
                    onClick={(e) => {
                      if (item.modal) {
                        e.preventDefault();
                        handleModalOpen(e, "#form_modal");
                      }
                    }}
                  >
                    <div className="ind-dot">
                      <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="2"
                        strokeLinecap="round"
                      >
                        {idx === 0 && (
                          <>
                            <polygon points="23 7 16 12 23 17 23 7" />
                            <rect x="1" y="5" width="15" height="14" rx="2" />
                          </>
                        )}
                        {idx === 1 && (
                          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        )}
                        {idx === 2 && (
                          <>
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                            <path d="M6 12v5c3 3 9 3 12 0v-5" />
                          </>
                        )}
                        {idx === 3 && (
                          <>
                            <path d="M4 4h16v2a8 8 0 0 1-16 0V4z" />
                            <path d="M12 10v10" />
                            <path d="M4 20h16" />
                          </>
                        )}
                        {idx === 4 && (
                          <>
                            <circle cx="12" cy="12" r="10" />
                            <polygon points="10 8 16 12 10 16 10 8" />
                          </>
                        )}
                        {idx === 5 && (
                          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        )}
                        {idx === 6 && (
                          <>
                            <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z" />
                            <polyline points="13 2 13 9 20 9" />
                          </>
                        )}
                        {idx === 7 && (
                          <>
                            <circle cx="12" cy="12" r="3" />
                            <path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83" />
                          </>
                        )}
                      </svg>
                    </div>
                    <span className="ind-lname">{item.text}</span>
                  </a>
                ))}
              </div>
            </div>
          </div>
          <div className="ind-cta">
            <p>
              Don't see your industry?{" "}
              <strong>
                We serve every sector - let us know your needs and we'll tailor
                a solution.
              </strong>
            </p>
            <button
              data-toggle="modal"
              data-target="#form_modal"
              className="btn-primary ind-cta-btn"
              onClick={openModal}
            >
              Schedule Free Consultations
            </button>
          </div>
        </div>
      </div>

      {/* Mobile Menu */}
      <div className={`mob-menu ${isMenuOpen ? "open" : ""}`} id="mobMenu">
        <div className="mob-inner">
          {serviceCategories.map((category, idx) => (
            <div key={idx} className="mob-acc">
              <button
                id={`mob-trigger-${idx}`}
                className={`mob-trigger ${openAccordion === idx ? "open" : ""}`}
                onClick={() => toggleAcc(idx)}
              >
                {category.title}
                <svg
                  className="arr"
                  width="14"
                  height="14"
                  viewBox="0 0 12 12"
                  fill="none"
                  stroke="currentColor"
                  strokeWidth="2"
                >
                  <polyline points="2 4 6 8 10 4" />
                </svg>
              </button>
              <div
                className={`mob-body ${openAccordion === idx ? "open" : ""}`}
              >
                {category.links.map((link, linkIdx) => {
                  if (link.modal) {
                    return (
                      <a
                        key={linkIdx}
                        href="#"
                        className="mob-svc"
                        onClick={(e) => {
                          e.preventDefault();
                          handleModalOpen(e, "#form_modal");
                        }}
                      >
                        {link.text}
                      </a>
                    );
                  } else if (link.href) {
                    return (
                      <a key={linkIdx} href={link.href} className="mob-svc">
                        {link.text}
                      </a>
                    );
                  }
                  return null;
                })}
              </div>
            </div>
          ))}
          <div className="mob-acc">
            <button
              className={`mob-trigger ${openAccordion === serviceCategories.length ? "open" : ""}`}
              onClick={() => toggleAcc(serviceCategories.length)}
            >
              Industries
              <svg
                className="arr"
                width="14"
                height="14"
                viewBox="0 0 12 12"
                fill="none"
                stroke="currentColor"
                strokeWidth="2"
              >
                <polyline points="2 4 6 8 10 4" />
              </svg>
            </button>
            <div
              className={`mob-body ${openAccordion === serviceCategories.length ? "open" : ""}`}
            >
              <div className="mob-glbl">Core Industries</div>
              {industryCategories.core.map((item, idx) => (
                <a
                  key={`mob-core-${idx}`}
                  href={item.href || "#"}
                  className="mob-svc"
                  onClick={(e) => {
                    if (item.modal) {
                      e.preventDefault();
                      handleModalOpen(e, "#form_modal");
                    }
                  }}
                >
                  {item.text}
                </a>
              ))}
              <div className="mob-glbl">More Industries</div>
              {industryCategories.more.map((item, idx) => (
                <a
                  key={`mob-more-${idx}`}
                  href={item.href || "#"}
                  className="mob-svc"
                  onClick={(e) => {
                    if (item.modal) {
                      e.preventDefault();
                      handleModalOpen(e, "#form_modal");
                    }
                  }}
                >
                  {item.text}
                </a>
              ))}
            </div>
          </div>
          <div class="mob-top-links">
            <a href="https://sisgain.ae/about" class="mob-svc">
              About
            </a>
            <a href="https://sisgain.ae/contact" class="mob-svc">
              Contact
            </a>
            <a href="https://sisgain.ae/portfolio" class="mob-svc">
              Portfolio
            </a>
            <a href="https://sisgain.ae/blogs/" class="mob-svc">
              Blog
            </a>
            <a
              href="https://wa.me/971568485757?text=Hi, I want to know more about your services."
              target="_blank"
              class="mob-svc btn-whatsapp-mobile"
            >
              <img
                loading="lazy"
                src="https://sisgain.com/assets/images/WhatsApp.svg.webp"
                alt="whatsapp icon"
              />
            </a>
          </div>
        </div>
      </div>
    </>
  );
};

export default Navbar;
