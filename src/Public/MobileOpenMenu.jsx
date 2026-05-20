

import React, { useState } from 'react';
import MenuIcon from '@mui/icons-material/Menu';
import CloseIcon from '@mui/icons-material/Close';

const MobileMenu = () => {
    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const [activeDropdowns, setActiveDropdowns] = useState({});

    const toggleMenu = () => {
        setIsMenuOpen(!isMenuOpen);
    };

    const toggleDropdown = (index) => {
        setActiveDropdowns((prevState) => ({
            ...prevState,
            [index]: !prevState[index],  // Toggle the dropdown visibility
        }));
    };

    return (
        <div className="mobile-menu-container">
            <div className="mobile_logo">
                <a href="https://sisgain.ae/" > <img src="https://sisgain.ae/assets/images/main_logo.webp" alt="Logo" className="logo-img" /></a>
            </div>

            <button className="menu-toggle" onClick={toggleMenu}>
                {isMenuOpen ? <CloseIcon /> : <MenuIcon />}
            </button>

            <nav className={`mobile_menu ${isMenuOpen ? 'open' : ''}`}>
                <ul>
                    <li>
                        <a href="https://sisgain.ae" >Home</a>
                    </li>
                    <li>
                        <a href="https://sisgain.ae">About Us</a>
                    </li>
                    <li>
                        <a href="https://sisgain.ae/contact" >Contact Us</a>
                    </li>
                    <li>
                        <a href="https://sisgain.com/portfolio">Portfolio</a>
                    </li>
                    <li>
                        <a href="https://sisgain.ae/blogs">Blogs</a>
                    </li>
                    <div class="mobilemenu_call_form">
                      
                        <button class="ml-1" style={{background: 'linear-gradient(126deg,#f5a623,#f76b1c)', width:'60%'}}>
                            <a href="tel:+971 56-848-5757"> <i class="fa fa-phone"></i> Call us Now</a> </button>
                    </div>

                </ul>
            </nav>
        </div>
    );
};

export default MobileMenu;
