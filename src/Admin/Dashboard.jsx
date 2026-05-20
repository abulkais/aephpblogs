import React, { useState, useEffect } from 'react';
import axios from 'axios';

export const Dashboard = () => {
    const [totalBlogs, setTotalBlogs] = useState(0);
    const [totalAuthors, setTotalAuthors] = useState(0);
    const [totalCategories, setTotalCategories] = useState(0);
    const [categories, setCategories] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        const fetchData = async () => {
            try {
                setLoading(true);
                setError(null);

                // Fetch posts and categories in parallel
                const [postsResponse, categoriesResponse] = await Promise.all([
                    axios.get("https://blogbackend.sisgain.com/api/posts"),
                    axios.get("https://blogbackend.sisgain.com/api/categories")
                ]);

                const blogs = postsResponse.data;
                const categoriesData = categoriesResponse.data;

                setTotalBlogs(blogs.length);
                const uniqueAuthors = new Set(blogs.map(blog => blog.authorName));
                setTotalAuthors(uniqueAuthors.size);
                setTotalCategories(categoriesData.length);
                setCategories(categoriesData);
            } catch (err) {
                console.error("Error fetching data", err);
                setError("Failed to fetch data. Please try again later.");
            } finally {
                setLoading(false);
            }
        };

        fetchData();
    }, []);

 

    if (error) {
        return (
            <div className="container py-5">
                <div className="alert alert-danger" role="alert">
                    {error}
                </div>
            </div>
        );
    }

    return (
        <div className="dashboard-container">
            <div className="container py-4">
                <h3 className="mb-4">Dashboard Overview</h3>

                <div className="row">
                    <div className="col-md-3 mb-4">
                        <div className='dashborad_box'>
                         
                                <h5 className="card-title">Total Blogs</h5>
                                <p className="card-value">{totalBlogs}</p>
                           
                        </div>
                    </div>

                    <div className="col-md-3 mb-4">
                        <div className='dashborad_box'>
                           
                                <h5 className="card-title">Total Authors</h5>
                                <p className="card-value">{totalAuthors}</p>
                          
                        </div>
                    </div>

                    <div className="col-md-3 mb-4">
                        <div className='dashborad_box'>
                           
                                <h5 className="card-title">Total Categories</h5>
                                <p className="card-value">{totalCategories}</p>
                         
                        </div>
                    </div>
                </div>

            </div>
        </div>
    );
};

export default Dashboard;