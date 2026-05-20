

import React, { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import axios from "axios";
import { format } from 'date-fns';
import EditIcon from '@mui/icons-material/Edit';
import DeleteIcon from '@mui/icons-material/Delete';
import RemoveRedEyeOutlinedIcon from '@mui/icons-material/RemoveRedEyeOutlined';
import KeyboardDoubleArrowDownIcon from '@mui/icons-material/KeyboardDoubleArrowDown';
import KeyboardDoubleArrowUpIcon from '@mui/icons-material/KeyboardDoubleArrowUp';
import PublicIcon from '@mui/icons-material/Public';
import PublicOffIcon from '@mui/icons-material/PublicOff';
import { ToastContainer, toast } from "react-toastify";
import "react-toastify/dist/ReactToastify.css";

const BlogManagement = () => {
    const [posts, setPosts] = useState([]); // All posts
    const [displayPosts, setDisplayPosts] = useState([]); // Posts to display (filtered)
    const [searchQuery, setSearchQuery] = useState(""); // For search functionality
    const [paginationCount, setPaginationCount] = useState(10); // For pagination (default to 10 posts)
    const [isReverse, setIsReverse] = useState(false); // Track display mode (normal or reverse)
    const navigate = useNavigate();
    const [loading, setLoading] = useState(true);

    // Fetch all blog posts on component mount
    useEffect(() => {


        const fetchPosts = async () => {
            setLoading(true);
            try {
                const response = await axios.get("https://blogbackend.sisgain.com/api/posts");
                const sortedPosts = response.data.sort((a, b) => new Date(b.createdDate) - new Date(a.createdDate)); // Sort by createdDate descending
                setPosts(sortedPosts);
                setDisplayPosts(sortedPosts.slice(0, paginationCount)); // Initially display limited posts
            } catch (error) {
                console.error("Error fetching posts", error);
            } finally {
                setLoading(false);
            }
        };
        fetchPosts();
    }, [paginationCount]);

    if (loading) {
        return (
            <div style={{ display: "flex", justifyContent: "center", alignItems: "center", height: "100vh" }}>
                <div class="dotted-loader"></div>
            </div>
        );
    }

    // Function to handle post deletion
    const handleDelete = async (slug) => {
        const confirmDelete = window.confirm("Are you sure you want to delete this post?");
        if (confirmDelete) {
            try {
                await axios.delete(`https://blogbackend.sisgain.com/api/posts/${slug}`);
                const updatedPosts = posts.filter(post => post.slug !== slug);
                setPosts(updatedPosts);
                setDisplayPosts(updatedPosts.slice(0, paginationCount)); // Update displayed posts
                toast.success("Post deleted successfully");
            } catch (error) {
                console.error("Error deleting post", error);
                alert("Failed to delete post");
            }
        }
    };

    // Function to handle post selection for update
    const handleUpdate = (slug) => {
        navigate(`/admin/${slug}`); // Navigate to the update page with the post slug
    };

    // Handle pagination input
    const handlePaginationChange = (e) => {
        const count = parseInt(e.target.value, 20) || 1; // Default to 1 if input is invalid
        setPaginationCount(count);
        setDisplayPosts(posts.slice(0, count)); // Adjust the displayed posts
    };

    // Handle search input
    const handleSearchChange = (e) => {
        const query = e.target.value.toLowerCase();
        setSearchQuery(query);
        const filteredPosts = posts.filter(post => post.title.toLowerCase().includes(query));
        setDisplayPosts(filteredPosts.slice(0, paginationCount)); // Filter and apply pagination
    };

    const formatDate = (dateString) => {
        const date = new Date(dateString);
        return format(date, 'd MMM yyyy / h:mm a'); // "1 Sep 2024"
    };

    // Function to toggle the display order of the posts
    const toggleDisplayOrder = () => {
        setIsReverse(!isReverse);
    };

    // Filtered and sorted displayPosts
    const sortedPosts = isReverse ? [...displayPosts].reverse() : displayPosts;

    // Calculate starting index for serial numbers
    const startingIndex = isReverse ? posts.length - displayPosts.length : 0;


    const handleToggleStatus = async (slug) => {

        try {
            const response = await axios.put(`https://blogbackend.sisgain.com/api/posts/${slug}/toggle-status`);
            const updatedPosts = posts.map((post) =>
                post.slug === slug ? { ...post, status: post.status === "enabled" ? "disabled" : "enabled" } : post
            );
            setPosts(updatedPosts);
            setDisplayPosts(updatedPosts.slice(0, paginationCount)); // Update displayed posts

            const toggledPost = updatedPosts.find((post) => post.slug === slug);
            if (toggledPost.status == 'enabled') {
                toast.success('Post has been enabled');
            } else {
                toast.warning('Post has been disabled');
            }


        } catch (error) {
            console.error("Error toggling blog status:", error);
            alert("Failed to toggle blog status");
        }
    };

    return (
        <>
            <ToastContainer />
            <div className="container-fluid">
                <div className="d-flex mt-4" style={{ justifyContent: 'space-between' }}>
                    <div className="form-group">
                        <select className="form-control" value={paginationCount} onChange={handlePaginationChange}>
                            <option value={10}> Show 10 Entries</option>
                            <option value={50}> Show 50 Entries</option>
                            <option value={100}> Show 100 Entries</option>
                            <option value={200}> Show 200 Entries</option>
                            <option value={Number.MAX_SAFE_INTEGER}> Show  Infinite Entries</option>

                        </select>
                    </div>

                    <div className="form-group">
                        <input
                            type="search"
                            placeholder="Search Blog"
                            className="form-control"
                            value={searchQuery}
                            onChange={handleSearchChange}
                        />
                    </div>
                </div>
                <div class="table-responsive">
                    <table className="table table-bordered table-striped table-hover">
                        <thead style={{ position: 'sticky', top: '1px', backgroundColor: '#000', padding: '1rem 5px 5px 0px', color: "#fff" }}>
                            <tr>
                                <th style={{ cursor: 'pointer' }} onClick={toggleDisplayOrder}> {isReverse ? <KeyboardDoubleArrowUpIcon /> : <KeyboardDoubleArrowDownIcon />}</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {sortedPosts.map((post, index) => (
                                <tr key={post.slug}>
                                    <td>{isReverse ? startingIndex + (sortedPosts.length - index) : startingIndex + index + 1}</td>
                                    <td style={{ width: '40%' }}>{post.title}</td>
                                    <td className="author_and_Img">
                                        <span> {post.authorName}</span>
                                        <img src={`https://blogbackend.sisgain.com${post.authorImg}`} style={{ width: '40px', height: '40px', background: 'blue', borderRadius: '100px', marginLeft: '5px' }} alt={`${post.authorName}'s image`} />
                                    </td>
                                    <td>{formatDate(post.createdDate)}</td>
                                    <td>

                                        <button
                                            className={`btn btn-${post.status === "disabled" ? "danger" : "success"} btn-sm mr-2`}
                                            onClick={() => handleToggleStatus(post.slug)}
                                        >
                                            {post.status === "disabled" ? <PublicOffIcon /> : <PublicIcon />}
                                        </button>
                                        <button className="btn btn-info mr-3 btn-sm" onClick={() => handleUpdate(`admin/${post.slug}`)}>
                                            <EditIcon />
                                        </button>


                                        <a href={`/blogs/${post.slug}`} className="btn btn-success btn-sm mr-3" target="_blank" rel="noopener noreferrer">
                                            <RemoveRedEyeOutlinedIcon />
                                        </a>

                                        <button className="btn btn-danger btn-sm" onClick={() => handleDelete(post.slug)}>
                                            <DeleteIcon />
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </>
    );
};

export default BlogManagement;
