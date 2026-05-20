import React, { useState, useEffect } from "react";
import axios from "axios";
import { ToastContainer, toast } from "react-toastify";
import "react-toastify/dist/ReactToastify.css";

const AddCategories = () => {
  const [name, setName] = useState("");
  const [categories, setCategories] = useState([]);
  const [posts, setPosts] = useState([]); // New state for posts
  // Fetch all categories
  const fetchCategories = async () => {
    try {
      const response = await axios.get("https://blogbackend.sisgain.com/api/categories");
      setCategories(response.data);
    } catch (error) {
      console.error("Error fetching categories:", error);
    }
  };
  const fetchPosts = async () => {
    try {
      const response = await axios.get("https://blogbackend.sisgain.com/api/posts");
      setPosts(response.data);
    } catch (error) {
      console.error("Error fetching posts:", error);
    }
  };
  useEffect(() => {
    fetchCategories();
    fetchPosts();
  }, []);

  // Add a new category
  const addCategory = async () => {
    if (!name) {
      toast.warning("Please provide Unique Category Name");
      return;
    }

    // Check for duplicate category name on the client side
    if (categories.some(category => category.name.toLowerCase() === name.toLowerCase())) {
      toast.warning("Category name already exists");
      return;
    }
    const formData = new FormData();
    formData.append("name", name);
    try {
      await axios.post("https://blogbackend.sisgain.com/api/categories", formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });

      fetchCategories(); // Refresh categories list
      setName("");
      toast.success("Category added successfully!");
    } catch (error) {
      if (error.response && error.response.data.error) {
        const errorMessage = error.response.data.error;

        // Check if the error is a duplicate entry error
        if (errorMessage.includes("ER_DUP_ENTRY")) {
          toast.warning(
            "Category name already exists. Please choose a different name."
          );
        } else {
          toast.error("Failed to add category. Please try again.");
        }
      } else {
        console.error("Unexpected error:", error);
        toast.error("An unexpected error occurred.");
      }
    }
  };

  const getPostCountForCategory = (categoryId) => {
    return posts.filter(post => post.category_id === categoryId && post.status === "enabled").length;
  };

  return (
    <>
      <ToastContainer />
      <div className="container">
        <h3 className="mt-3 mb-3">Add Categories</h3>
        <div className="row">
          <div className="col-lg-4">
            <div className="form-group">
              <input
                style={{ textTransform: "capitalize" }}
                type="text"
                placeholder="Category Name"
                value={name}
                onChange={(e) => setName(e.target.value)}
                className="form-control"
                required
              />
            </div>
          </div>

          <div className="col-lg-3">
            <div className="form-group">
              <button
                className="btn btn-block btn-success"
                onClick={addCategory}
              >
                Add Category
              </button>
            </div>
          </div>
        </div>
        <h4 className="mt-3 mb-3"> All Categories</h4>
        <div className="row">
          {categories.map((category) => {
            const noofblog = getPostCountForCategory(category.id); // Calculate the number of posts for this category
            return (
              <div className="col-lg-3" key={category.id}>
                <a href={`/blogs/category/${category.slug}`} target="_blank">
                  <div className="category-box">
                    {category.name} ({noofblog})
                  </div>
                </a>
              </div>
            );
          })}
        </div>
      </div>
      {/* Display list of categories */}
    </>
  );
};

export default AddCategories;
