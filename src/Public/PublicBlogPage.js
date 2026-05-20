import React, { useState, useEffect, useRef } from "react";
import axios from "axios";
import { useParams, Link } from "react-router-dom";
import HomeIcon from '@mui/icons-material/Home';
import Footer from "./footer";
import Navbar from "./Navbar";
import { format } from 'date-fns';
import AccountCircleIcon from '@mui/icons-material/AccountCircle';
import TodayIcon from '@mui/icons-material/Today';
import ArrowBackIosIcon from '@mui/icons-material/ArrowBackIos';
import ArrowForwardIosIcon from '@mui/icons-material/ArrowForwardIos';
import { generateSEOMetaTags } from './seo';

function PublicBlogPage() {
  const { slug } = useParams();
  const [post, setPost] = useState(null);
  const [error, setError] = useState(null);
  const [trendingPosts, setTrendingPosts] = useState([]);
  const [searchTerm, setSearchTerm] = useState("");
  const [currentIndex, setCurrentIndex] = useState(0);
  const [headings, setHeadings] = useState([]);
  const [activeHeading, setActiveHeading] = useState(null);
  const contentRef = useRef(null);
  const [categories, setCategories] = useState([]);
  // State to manage which FAQ accordion item is open
  const [openFaqIndex, setOpenFaqIndex] = useState(null);
  const [showModal, setShowModal] = useState(false);



  useEffect(() => {
    if (!slug) return;

    const fetchPostAndCheckCategory = async () => {
      try {
        const response = await axios.get(`https://blogbackend.sisgain.com/api/post/${slug}`);
        const postData = response.data;

        if (!postData.category_id) {
          console.error("Post category_id is undefined or null");
          return;
        }

        // Temporarily hardcode the category check for testing
        if (postData.category_id === 32) { // 32 is "Restaurant POS Software"
          console.log("Category ID matches 32 (Restaurant POS Software). Opening modal...");
          const timer = setTimeout(() => {
            setShowModal(true);
            console.log("Modal opened. showModal:", true);
          }, 5000);
          return () => clearTimeout(timer);
        } else {
          console.log("Category ID does not match 32.");
        }
      } catch (err) {
        console.error("Error checking post:", err);
      }
    };
    fetchPostAndCheckCategory();
  }, [slug]);
  const formatDate = (dateString) => {
    if (!dateString) return "Date unavailable";

    const date = new Date(dateString);
    if (isNaN(date.getTime())) return "Invalid date";

    return format(date, 'd MMM yyyy');
  };

  const handleCloseModal = () => {
    setShowModal(false);
  };

  useEffect(() => {
    const fetchPost = async () => {
      try {
        const response = await axios.get(`https://blogbackend.sisgain.com/api/post/${slug}`);
        const postData = response.data;

        // Process post content for headings
        const tempDiv = document.createElement("div");
        tempDiv.innerHTML = postData.content;

        const collectedHeadings = [];
        const tags = ["h2", "h3", "h4"];
        tags.forEach((tag) => {
          const elems = tempDiv.getElementsByTagName(tag);
          Array.from(elems).forEach((el, index) => {
            const id = `${tag}-${index}-${el.textContent.trim().replace(/\s+/g, "-").toLowerCase()}`;
            el.id = id;
            collectedHeadings.push({ id, text: el.textContent, level: tag });
          });
        });

        setPost({
          ...postData,
          content: tempDiv.innerHTML,
        });
        setHeadings(collectedHeadings);
      } catch (err) {
        setError("Failed to fetch the blog post.");
      }
    };

    const fetchTrendingPosts = async () => {
      try {
        const response = await axios.get("https://blogbackend.sisgain.com/api/posts");
        const enabledPosts = response.data.filter(post => post.status === 'enabled');
        const sortedPosts = enabledPosts.sort((a, b) => new Date(b.createdDate) - new Date(a.createdDate));
        setTrendingPosts(sortedPosts);
      } catch (err) {
        console.error("Failed to fetch trending posts:", err);
      }
    };

    window.scrollTo({ top: 0 });
    fetchPost();
    fetchTrendingPosts();
  }, [slug]);

  useEffect(() => {
    const currentPostIndex = trendingPosts.findIndex((post) => post.slug === slug);
    if (currentPostIndex !== -1) {
      setCurrentIndex(currentPostIndex);
    }
  }, [trendingPosts, slug]);

  const fetchCategories = async () => {
    try {
      const response = await axios.get("https://blogbackend.sisgain.com/api/categories");
      const sortedCategories = response.data
        .slice()
        .sort((a, b) => new Date(b.createdDate) - new Date(a.createdDate));
      setCategories(sortedCategories);
    } catch (error) {
      console.error("Error fetching categories:", error);
    }
  };

  useEffect(() => {
    fetchCategories();
    const handleScroll = () => {
      if (!contentRef.current) return;

      const headingsElements = headings.map(h => document.getElementById(h.id));
      const scrollPosition = window.scrollY + 100;

      let currentActive = null;
      headingsElements.forEach((el, index) => {
        if (el && el.offsetTop <= scrollPosition) {
          currentActive = headings[index].id;
        }
      });

      setActiveHeading(currentActive);
    };

    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, [headings]);

  const handleTOCClick = (id) => {
    const element = document.getElementById(id);
    if (element) {
      const offset = 100;
      const elementPosition = element.getBoundingClientRect().top;
      const offsetPosition = elementPosition + window.pageYOffset - offset;

      window.scrollTo({
        top: offsetPosition,
        behavior: "smooth",
      });

      setActiveHeading(id);
      setTimeout(() => {
        const newElement = document.getElementById(id);
        if (newElement) {
          newElement.classNameList.add('heading-highlight');
          setTimeout(() => {
            newElement.classNameList.remove('heading-highlight');
          }, 5000);
        }
      }, 500);
    }
  };

  // Function to toggle FAQ accordion items
  const toggleAccordion = (index) => {
    setOpenFaqIndex(openFaqIndex === index ? null : index);
  };

  const prevPost = trendingPosts[currentIndex - 1];
  const nextPost = trendingPosts[currentIndex + 1];

  const stripHtmlTags = (html) => {
    const doc = new DOMParser().parseFromString(html, "text/html");
    return doc.body.textContent || "";
  };

  const filteredTrendingPosts = trendingPosts
    .filter(post => post.title.toLowerCase().includes(searchTerm.toLowerCase()))
    .slice(0, 50);

  if (error) {
    return <p>{error}</p>;
  }

  if (!post) {
    return (
      <div id="preloader">
        <img src="https://sisgain.ae/blogs/loading.gif" alt="Loading" />
      </div>
    );
  }

  // Parse FAQs from post data
  const faqs = post.faqs ? JSON.parse(post.faqs) : [];

  return (
    <>
      {generateSEOMetaTags(post)}

      <Navbar />
      <section className="blog_banner publicblogBanner">
        <div className="container">
          <div className="row align-items-center">
            <div className="col-lg-8">
              <h1>{post.title}</h1>
              <p className="breadcrumbs">
                <a className="mr-2" href="https://sisgain.ae">
                  <HomeIcon />
                </a>{" / "}
                <a className="ml-2 mr-2" href="https://sisgain.ae/blogs/">Blogs</a> {" / "}
                <a className="ml-2" href={`/blogs/${post.url}`}>{post.title}</a>
              </p>
              <p style={{ color: '#fff', display: 'flex', gap: '10px' }}>
                <span style={{ display: 'flex', alignItems: 'center' }}>
                  <AccountCircleIcon className="mr-1" /> {post.authorName}
                </span>{" • "}
                <span style={{ display: 'flex', alignItems: 'center' }}>
                  <TodayIcon className="mr-1" />{formatDate(post.createdDate)}
                </span>
              </p>
            </div>
            <div className="col-lg-4">
              <img
                loading="lazy"
                data-src="https://sisgain.ae/blogs/blog_banner_right.webp"
                src="https://sisgain.ae/blogs/blog_banner_right.webp"
                alt="banner img"
              />
            </div>
          </div>
        </div>
      </section>
      <div className="container publicBlog ">
        <div className="row">

          <div className="col-lg-9">
            <div className="blog-content-card">
              <img
                src={`https://blogbackend.sisgain.com${post.banner_image}`}
                alt={`${post.title} banner`}
                style={{ borderRadius: '5px' }}
              />
              <div
                ref={contentRef}
                dangerouslySetInnerHTML={{ __html: post.content }}
                className="mt-3"
              />
              {/* FAQs Section with Accordion Design */}
              {faqs.length > 0 && (
                <div className="faq-section">
                  <h4 className="faqHead">Frequently Asked Questions</h4>
                  <div className="accordion">
                    {faqs.map((faq, index) => (
                      <div className="accordion-item" key={index}>
                        <button
                          id={`accordion-button-${index}`}
                          aria-expanded={openFaqIndex === index}
                          onClick={() => toggleAccordion(index)}
                        >
                          <h4 className="accordion-title">{faq.question}</h4>
                          <span className="icon" aria-hidden="true"></span>
                        </button>
                        <div className="accordion-content">
                          <p>{faq.answer}</p>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
              )}
              <div className="browse_categroies">
                <h4>Browse Categories</h4>
                <div className="browsecategorywidget">
                  {categories.map((category) => (
                    <Link
                      key={category.id}
                      to={`/blogs/category/${category.slug}`}
                      className="category-link"
                    >
                      {category.name}
                    </Link>
                  ))}
                </div>
              </div>
              <div className="author-box">
                <div className="author-box_inner">
                  <img
                    src={`https://blogbackend.sisgain.com${post.authorImg}`}
                    alt="author"
                    className="author-image"
                  />
                  <div className="author-info">
                    <h6>{post.authorName}</h6>
                    <p className="publish-date">
                      {new Date(post.createdDate).toLocaleDateString("en-GB", {
                        day: "2-digit",
                        month: "short",
                        year: "numeric",
                      })}
                    </p>
                  </div>
                </div>
                <div>
                  {prevPost ? (
                    <Link
                      to={`/blogs/${prevPost.slug}`}
                      className="btn pr-2 pl-2 "
                      style={{ background: "#0a78be", color: "#fff", textDecoration: "none" }}
                    >
                      <ArrowBackIosIcon /> Prev
                    </Link>
                  ) : (
                    <button
                      className="btn "
                      style={{ background: "#ccc", cursor: "not-allowed", opacity: 0.5, color: "#fff" }}
                      disabled
                    >
                      <ArrowBackIosIcon /> Prev
                    </button>
                  )}
                  {nextPost ? (
                    <Link
                      to={`/blogs/${nextPost.slug}`}
                      className="btn px-2"
                      style={{ background: "#0a78be", color: "#fff", textDecoration: "none" }}
                    >
                      Next <ArrowForwardIosIcon />
                    </Link>
                  ) : (
                    <button
                      className="btn px-2"
                      style={{ background: "#ccc", cursor: "not-allowed", opacity: 0.5, color: "#fff" }}
                      disabled
                    >
                      Next <ArrowForwardIosIcon />
                    </button>
                  )}
                </div>
              </div>
            </div>
          </div>
          <div className="col-lg-3">
            <section className="trending_sec">
              <div className="toc-container mb-4">
                <h5 className="sidebar-title">📚 Table of Contents</h5>
                <span className="footer_sep2"></span>
                <ul className="toc-list" style={{ listStyle: 'none', paddingLeft: '0' }}>
                  {headings.map((h, i) => (
                    <li
                      key={i}
                      className={`toc-item ${activeHeading === h.id ? 'active' : ''}`}
                      style={{ padding: '5px 0px 0px 0px' }}
                    >
                      <button
                        onClick={() => handleTOCClick(h.id)}
                        className="toc-link"
                        style={{
                          background: 'none',
                          border: 'none',
                          color: activeHeading === h.id ? '#0a78be' : '#333',
                          cursor: 'pointer',
                          textAlign: 'start',
                          width: '100%',
                        }}
                      >
                        {h.text}
                      </button>
                    </li>
                  ))}
                </ul>
              </div>

              <div className="form-group position-relative trending_search">
                <input
                  type="search"
                  value={searchTerm}
                  onChange={(e) => setSearchTerm(e.target.value)}
                  className="form-control rounded-pill"
                  placeholder="Search By Keyword"
                  required
                />
                <button type="submit" className="search-btn border-0 bg-transparent" aria-label="Search">
                  <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 36 36" fill="none">
                    <path d="M16.5 28.5C23.1274 28.5 28.5 23.1274 28.5 16.5C28.5 9.87258 23.1274 4.5 16.5 4.5C9.87258 4.5 4.5 9.87258 4.5 16.5C4.5 23.1274 9.87258 28.5 16.5 28.5Z" stroke="black" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"></path>
                    <path d="M31.5 31.5L24.975 24.975" stroke="black" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"></path>
                  </svg>
                </button>
              </div>
              <h3>Related Posts</h3>
              <span className="footer_sep2"></span>
              <div className="filtered_posts">
                {filteredTrendingPosts.map((post) => (
                  <div className="trending_div" key={post.slug}>
                    <Link to={`/blogs/${post.slug}`}>
                      <h4>{post.title}</h4>
                      <p>{stripHtmlTags(post.content).slice(0, 100)}...</p>
                    </Link>
                  </div>
                ))}
              </div>
            </section>
          </div>
        </div>
      </div>

      {showModal && window.innerWidth > 500 && (
        <div
          className="modal fade pos-popup show"
          id="popupModal"
          tabIndex="-1"
          role="dialog"
          aria-modal="true"
          style={{
            paddingRight: '15px',
            display: 'block',
            background: '#0000008c',
          }}
        >
          <div className="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div className="modal-content position-relative">
              <button
                type="button"
                className="custom-close"
                aria-label="Close"
                onClick={handleCloseModal}
              >
                ×
              </button>
              <div className="modal-body text-center">
                <a href="https://pos.sisgain.ae/" target="_blank" rel="noopener noreferrer">
                  <img src="https://sisgain.ae/assets/images/pos/pos-popup-img.webp" alt="POS Popup Image" />
                </a>
              </div>
            </div>
          </div>
        </div>
      )}

      <Footer />
    </>
  );
}

export default PublicBlogPage;