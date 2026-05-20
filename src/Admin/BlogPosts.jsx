import React, { useState, useRef, useMemo, useEffect } from "react";
import Select from "react-select";
import { useForm } from "react-hook-form";
import axios from "axios";
import JoditEditor from "jodit-react";
import { ToastContainer, toast } from "react-toastify";
import "react-toastify/dist/ReactToastify.css";
import PostAddIcon from '@mui/icons-material/PostAdd';

const BlogPosts = ({ placeholder }) => {
    const { register, handleSubmit, reset, setValue } = useForm();
    const [bannerImage, setBannerImage] = useState(null);
    const [authorImg, setAuthorImg] = useState(null);
    const [editorContent, setEditorContent] = useState("");
    const [categories, setCategories] = useState([]);
    // State for FAQs
    const [showFaqFields, setShowFaqFields] = useState(false);
    const [faqs, setFaqs] = useState([]);
    const [faqQuestion, setFaqQuestion] = useState("");
    const [faqAnswer, setFaqAnswer] = useState("");

    const editor = useRef(null);

    const config = useMemo(
        () => ({
            readonly: false,
            placeholder: placeholder || 'Add Contents...',
            height: 400,
        }),
        [placeholder]
    );

    const handleTitleChange = (e) => {
        const title = e.target.value;
        setValue("title", title);
        const url = generateUrl(title);
        setValue("url", url);
    };

    // Fetch categories on component mount
    useEffect(() => {
        const fetchCategories = async () => {
            try {
                const response = await axios.get("https://blogbackend.sisgain.com/api/categories");
                setCategories(response.data);
            } catch (error) {
                console.error("Failed to fetch categories", error);
                toast.error("Failed to load categories.");
            }
        };
        fetchCategories();
    }, []);

    const generateUrl = (title) => {
        return title
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-|-$/g, '');
    };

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

    const onSubmit = async (data) => {
        if (!data.title) {
            toast.error("Title is required");
            return;
        }
        if (!data.description) {
            toast.error("Description is required");
            return;
        }
        if (!data.url) {
            toast.error("URL is required");
            return;
        }
        if (!bannerImage) {
            toast.error("Banner image is required");
            return;
        }
        if (!data.authorName) {
            toast.error("Author name is required");
            return;
        }
        if (!authorImg) {
            toast.error("Author image is required");
            return;
        }
        if (!editorContent) {
            toast.error("Content is required");
            return;
        }
        if (!data.category) {
            toast.error("Category is required");
            return;
        }

        try {
            // Check if URL already exists
            const checkResponse = await axios.get(`https://blogbackend.sisgain.com/api/post/check/${data.url}`);
            if (checkResponse.status !== 200) {
                toast.error("URL check failed.");
                return;
            }

            // Validate image types
            const validBannerImgTypes = ['image/webp'];
            if (!validBannerImgTypes.includes(bannerImage.type)) {
                toast.warning("Please upload a valid Webp image for the banner.");
                return;
            }

            const validAuthorImgTypes = ['image/webp'];
            if (!validAuthorImgTypes.includes(authorImg.type)) {
                toast.warning("Please upload a valid Webp image for the author.");
                return;
            }

            // Upload banner image
            const bannerFormData = new FormData();
            bannerFormData.append("bannerImage", bannerImage);
            const bannerResponse = await axios.post("https://blogbackend.sisgain.com/api/upload", bannerFormData, {
                headers: { "Content-Type": "multipart/form-data" },
            });

            // Upload author image
            const authorFormData = new FormData();
            authorFormData.append("authorImg", authorImg);
            const authorResponse = await axios.post("https://blogbackend.sisgain.com/api/upload/author", authorFormData, {
                headers: { "Content-Type": "multipart/form-data" },
            });

            // Prepare post data
            const postData = {
                ...data,
                content: editorContent,
                bannerImage: bannerResponse.data.imageUrl,
                authorImg: authorResponse.data.imageUrl,
                faqs: faqs.length > 0 ? JSON.stringify(faqs) : null, // Include FAQs as JSON string
            };

            // Submit post data
            await axios.post("https://blogbackend.sisgain.com/api/posts", postData);
            reset();
            setEditorContent("");
            setFaqs([]); // Reset FAQs
            setShowFaqFields(false);
            setBannerImage(null);
            setAuthorImg(null);

            toast.success("Blog posted successfully");
        } catch (error) {
            console.error("Error posting blog:", error);
            if (error.response && error.response.status === 409) {
                toast.error("Post with this URL already exists.");
            } else {
                toast.error("An error occurred while posting the blog.");
            }
        }
    };

    const categoryOptions = categories.map((category) => ({
        value: category.id,
        label: category.name,
    }));


      const handleRemoveFaq = (index) => {
        setFaqs(faqs.filter((_, i) => i !== index));
    };
    return (
        <div className="container mt-3 mb-3">
            <ToastContainer />
            <form onSubmit={handleSubmit(onSubmit)}>
                <div className="form-group">
                    <label>Title</label>
                    <input
                        className="form-control"
                        placeholder="Enter Title"
                        {...register("title")}
                        onChange={handleTitleChange}
                    />
                </div>
                <div className="form-group">
                    <label>Keywords</label>
                    <input
                        className="form-control"
                        placeholder="Enter Keywords"
                        {...register("keywords")}
                    />
                </div>
                <div className="form-group">
                    <label>Description</label>
                    <textarea
                        className="form-control"
                        placeholder="Enter Description"
                        rows="2"
                        {...register("description")}
                    />
                </div>
                <div className="form-group">
                    <label>Banner Image</label>
                    <input
                        className="form-control"
                        type="file"
                        onChange={(e) => setBannerImage(e.target.files[0])}
                    />
                </div>
                <div className="form-group">
                    <label>URL</label>
                    <input
                        className="form-control"
                        placeholder="Enter URL"
                        {...register("url")}
                    />
                </div>
                <div className="row">
                    <div className="col-lg-4">
                        <div className="form-group">
                            <label>Category</label>
                            <Select
                                options={categoryOptions}
                                placeholder="Search and select a category"
                                isSearchable
                                onChange={(selectedOption) => {
                                    setValue("category", selectedOption ? selectedOption.value : "");
                                }}
                                styles={{
                                    control: (base) => ({
                                        ...base,
                                        minWidth: 200,
                                    }),
                                }}
                            />
                        </div>
                    </div>
                    <div className="col-lg-4">
                        <div className="form-group">
                            <label>Author Name</label>
                            <input
                                className="form-control"
                                placeholder="Enter Author Name"
                                {...register("authorName")}
                            />
                        </div>
                    </div>
                    <div className="col-lg-4">
                        <div className="form-group">
                            <label>Author Image</label>
                            <input
                                className="form-control"
                                type="file"
                                onChange={(e) => setAuthorImg(e.target.files[0])}
                            />
                        </div>
                    </div>
                </div>


                <button
                    type="button"
                    className="btn btn-primary"
                    onClick={() => setShowFaqFields(!showFaqFields)}
                >
                    {showFaqFields ? "Hide FAQs" : "Add FAQs"}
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
                        {/* Display Added FAQs */}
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
                        tabIndex={3}
                        value={editorContent}
                        config={config}
                        onBlur={(newContent) => setEditorContent(newContent)}
                        onChange={() => { }}
                    />
                </div>


                <button className="btn btn-success" type="submit">
                    <PostAddIcon /> Add Post
                </button>
            </form>
        </div>
    );
};

export default BlogPosts;