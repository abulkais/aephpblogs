import React, { useEffect, useState, useMemo, useRef } from "react";
import { useParams } from "react-router-dom";
import axios from "axios";
import JoditEditor from "jodit-react";
import { Helmet } from "react-helmet";
import { ToastContainer, toast } from "react-toastify";
import "react-toastify/dist/ReactToastify.css";

const BlogUpdate = ({ placeholder }) => {
    const { slug } = useParams();
    const [title, setTitle] = useState("");
    const [url, setUrl] = useState("");
    const [keywords, setKeywords] = useState("");
    const [description, setDescription] = useState("");
    const [content, setContent] = useState("");
    const [bannerImage, setBannerImage] = useState(null);
    const [existingBannerImage, setExistingBannerImage] = useState("");
    // State for FAQs
    const [showFaqFields, setShowFaqFields] = useState(false);
    const [faqs, setFaqs] = useState([]);
    const [faqQuestion, setFaqQuestion] = useState("");
    const [faqAnswer, setFaqAnswer] = useState("");

    const editor = useRef(null);

    const config = useMemo(
        () => ({
            readonly: false,
            placeholder: placeholder || 'Start typing...',
            height: 400,
        }),
        [placeholder]
    );

    // Fetch post data when the component mounts
    useEffect(() => {
        const fetchPost = async () => {
            try {
                const response = await axios.get(`https://blogbackend.sisgain.com/api/post/${slug}`);
                setTitle(response.data.title);
                setKeywords(response.data.keywords || "");
                setDescription(response.data.description);
                setContent(response.data.content);
                setUrl(response.data.url);
                setExistingBannerImage(response.data.banner_image);
                // Load existing FAQs
                if (response.data.faqs) {
                    setFaqs(JSON.parse(response.data.faqs));
                }
            } catch (error) {
                console.error("Error fetching post", error);
                toast.error("Failed to load post data.");
            }
        };
        fetchPost();
    }, [slug]);

    // Add FAQ to the list
    const handleAddFaq = () => {
        if (!faqQuestion || !faqAnswer) {
            toast.error("Both FAQ question and answer are required.");
            return;
        }
        setFaqs([...faqs, { question: faqQuestion, answer: faqAnswer }]);
        setFaqQuestion("");
        setFaqAnswer("");
    };

    // Remove an FAQ from the list
    const handleRemoveFaq = (index) => {
        setFaqs(faqs.filter((_, i) => i !== index));
    };

    // Function to handle form submission for updating a post
    const handleUpdate = async (e) => {
        e.preventDefault();
        try {
            let imageUrl = existingBannerImage;

            if (bannerImage) {
                // Validate image type
                const validBannerImgTypes = ['image/webp'];
                if (!validBannerImgTypes.includes(bannerImage.type)) {
                    toast.warning("Please upload a valid Webp image for the banner.");
                    return;
                }

                // Upload new banner image
                const formData = new FormData();
                formData.append("bannerImage", bannerImage);
                const imageResponse = await axios.post("https://blogbackend.sisgain.com/api/upload", formData, {
                    headers: { "Content-Type": "multipart/form-data" },
                });
                imageUrl = imageResponse.data.imageUrl;
            }

            const postData = {
                url,
                title,
                keywords,
                description,
                content,
                bannerImage: imageUrl,
                faqs: faqs.length > 0 ? JSON.stringify(faqs) : null, // Include FAQs
            };

            // Update the post
            await axios.put(`https://blogbackend.sisgain.com/api/posts/${slug}`, postData);
            toast.success("Post updated successfully");
        } catch (error) {
            console.error("Error updating post", error);
            toast.error("Failed to update post.");
        }
    };

    return (
        <>
            <ToastContainer />
            <Helmet>
                <title>{title || "Update Blog Post"}</title>
            </Helmet>
            <div className="container mt-3 mb-3">
                <form onSubmit={handleUpdate}>
                    <div className="form-group">
                        <label>Title</label>
                        <input
                            className="form-control"
                            type="text"
                            value={title}
                            onChange={(e) => setTitle(e.target.value)}
                        />
                    </div>
                    <div className="form-group">
                        <label>Keywords</label>
                        <input
                            className="form-control"
                            type="text"
                            value={keywords}
                            onChange={(e) => setKeywords(e.target.value)}
                        />
                    </div>
                    <div className="form-group">
                        <label>Description</label>
                        <textarea
                            className="form-control"
                            rows="3"
                            value={description}
                            onChange={(e) => setDescription(e.target.value)}
                        />
                    </div>
                    <div className="form-group">
                        <label>Slug</label>
                        <input
                            readOnly
                            style={{ cursor: "not-allowed" }}
                            className="form-control"
                            type="text"
                            value={url}
                            onChange={(e) => setUrl(e.target.value)}
                        />
                    </div>
                    <div className="form-group">
                        <label>Banner Image</label>
                        <input
                            className="form-control"
                            type="file"
                            onChange={(e) => setBannerImage(e.target.files[0])}
                        />
                        {existingBannerImage && (
                            <p>
                                Existing Image: <img src={`https://blogbackend.sisgain.com${existingBannerImage}`} alt="Current Banner" style={{ width: '100px', height: 'auto', marginTop: '1rem' }} />
                            </p>
                        )}
                    </div>



                    {/* FAQ Section */}
                    <button
                        type="button"
                        className="btn btn-primary mb-3"
                        onClick={() => setShowFaqFields(!showFaqFields)}
                    >
                        {showFaqFields ? "Hide FAQs" : "Edit FAQs"}
                    </button>
                    {showFaqFields && (
                        <div className="faq-section mb-3">
                            <div className="form-group">
                                <label>FAQ Question</label>
                                <input
                                    className="form-control"
                                    placeholder="Enter FAQ Question"
                                    value={faqQuestion}
                                    onChange={(e) => setFaqQuestion(e.target.value)}
                                />
                            </div>
                            <div className="form-group">
                                <label>FAQ Answer</label>
                                <textarea
                                    className="form-control"
                                    placeholder="Enter FAQ Answer"
                                    rows="3"
                                    value={faqAnswer}
                                    onChange={(e) => setFaqAnswer(e.target.value)}
                                />
                            </div>
                            <button
                                type="button"
                                className="btn btn-secondary mb-3"
                                onClick={handleAddFaq}
                            >
                                Add FAQ to List
                            </button>
                            {/* Display Existing FAQs */}
                            {faqs.length > 0 && (
                                <div className="mt-3">
                                    <h5 className="mb-3 font-weight-bold">Current FAQs:</h5>
                                    <div className="d-flex flex-column">
                                        {faqs.map((faq, index) => (
                                            <div
                                                key={index}
                                                className="card mb-3 shadow-sm faq-item"
                                            >
                                                <div className="card-body d-flex justify-content-between align-items-start">
                                                    <div className="flex-grow-1">
                                                        <h6 className="card-title mb-1">{faq.question}</h6>
                                                        <p className="card-text text-muted">{faq.answer}</p>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        className="btn btn-danger btn-sm ml-3"
                                                        onClick={() => handleRemoveFaq(index)}
                                                    >
                                                        Remove
                                                    </button>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            )}
                        </div>
                    )}

                    <div className="form-group">
                        <label>Content</label>
                        <JoditEditor
                            ref={editor}
                            tabIndex={1}
                            value={content}
                            config={config}
                            onChange={(newContent) => setContent(newContent)}
                        />
                    </div>

                    <button className="btn btn-success" type="submit">Update Post</button>
                </form>
            </div>
        </>
    );
};

export default BlogUpdate;