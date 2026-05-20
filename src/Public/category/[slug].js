import React, { useEffect, useState } from "react";
import axios from "axios";
import { useParams, Link } from "react-router-dom";  // Import from react-router-dom
import { format } from "date-fns";
import Navbar from "../Navbar";
import Footer from "../footer";

const CategoryPage = () => {
    const { slug } = useParams(); // Get the category slug from the URL using useParams hook
    const [posts, setPosts] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [showModal, setShowModal] = useState(false);

    useEffect(() => {
        // Check if slug matches 'restaurant-pos-software' and show modal after 5 seconds
        if (slug === 'restaurant-pos-software') {
            const timer = setTimeout(() => {
                setShowModal(true);
            }, 5000);

            return () => clearTimeout(timer); // Cleanup timer on unmount
        }
    }, [slug]);
    useEffect(() => {
        if (!slug) return;

        const fetchCategoryPosts = async () => {
            try {
                const response = await axios.get(`https://blogbackend.sisgain.com/api/posts`, {
                    params: { categorySlug: slug }, // Pass the slug to filter by category
                });
                const sortedPosts = response.data
                    .slice() // Create a shallow copy to avoid mutating the original array
                    .sort((a, b) => new Date(b.createdDate) - new Date(a.createdDate));

                setPosts(sortedPosts);
            } catch (err) {
                console.error("Error fetching category posts:", err);
                setError("Failed to load posts for this category.");
            } finally {
                setLoading(false);
            }
        };


        fetchCategoryPosts();
    }, [slug]);

    if (loading) {
        return (
            <div id="preloader">
                <img src="https://sisgain.ae/blogs/loading.gif" alt="Loading" />
            </div>
        );
    }
    if (error) return <div>{error}</div>;

    return (
        <>
            <Navbar />

            <div className="container mt-5 mb-4">
                <h2 className="mb-4">
                    What do you want to learn in{" "}
                    <strong>
                        {slug
                            .replace(/-/g, " ")
                            .toLowerCase()
                            .replace(/^\w/, (char) => char.toUpperCase())
                        }
                    </strong>?
                </h2>

                <div className="row">
                    {posts.length === 0 ? (
                        <p>No posts available for this category.</p>
                    ) : (
                        posts.map((post) => (
                            <div key={post.id} className="col-xl-3 col-lg-3 col-md-4 col-12">
                                <div className="blog-tile">
                                    <Link to={`/blogs/${post.slug}`}>
                                        <div className="blog-featured-image">
                                            <img
                                                src={`https://blogbackend.sisgain.com${post.banner_image}`}
                                                className="card-img"
                                                alt={post.title}
                                            />
                                        </div>
                                        <div className="blog-info">
                                            <h5 className="card-title">{post.title}</h5>
                                            <div className="d-flex">
                                                <span className="text-muted">
                                                    {format(new Date(post.createdDate), "d MMM yyyy")}
                                                </span>
                                                <span> Read More</span>
                                            </div>
                                        </div>
                                    </Link>
                                </div>
                            </div>
                        ))
                    )}
                </div>
            </div>

            {showModal && (
                <div className="modal fade pos-popup show" id="popupModal" tabIndex="-1" role="dialog" aria-modal="true" style={{ paddingRight: '15px', display: 'block', background: '#0000008c' }}>
                    <div className="modal-dialog modal-lg modal-dialog-centered" role="document">
                        <div className="modal-content position-relative">
                            <button
                                type="button"
                                className="custom-close"
                                aria-label="Close"
                                onClick={() => setShowModal(false)}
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
};

export default CategoryPage;
