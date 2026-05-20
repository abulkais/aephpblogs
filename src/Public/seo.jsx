// seo.js
import { Helmet } from 'react-helmet';

export const generateSEOMetaTags = (post) => {

    const faqJsonLd = post.faqs
        ? {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": JSON.parse(post.faqs).map((faq) => ({
                "@type": "Question",
                "name": faq.question,
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": faq.answer,
                },
            })),
        }
        : null;


    return (
        <Helmet>
            <title>{post.title}</title>
            <meta name="description" content={post.description} />
            {/* <meta name="keywords" content={post.keywords} /> */}
            <meta name="user-interest" content={post.keywords} />
            <link rel="icon" to="" type="image/x-icon" />
            <link rel="canonical" to={`https://sisgain.ae/blogs/${post.url}`} />
            <meta name="author" content={post.authorName} />

            <meta name="coverage" content="Worldwide" />
            <meta name="fb:page_id" content="SISGAIN" />
            <meta property="og:type" content="blogs" />
            <meta property="og:url" content={`https://sisgain.ae/blogs/${post.url}`} />
            <meta property="og:title" content={post.title} />
            <meta property="og:description" content={post.description} />
            <meta property="og:image" content={`https://blogbackend.sisgain.com/${post.banner_image}`} />
            <meta property="og:image:width" content="1200" />
            <meta property="og:image:height" content="630" />

            <meta name="twitter:card" content="summary_large_image" />
            <meta name="twitter:title" content={post.title} />
            <meta name="twitter:description" content={post.description} />
            <meta name="twitter:image" content={`https://blogbackend.sisgain.com/${post.banner_image}`} />
            <meta name="twitter:url" content={`https://sisgain.ae/blogs/${post.url}`} />


            <meta name="og:site_name" content="SIAGAIN" />
            <meta name="distribution" content="global" />
            <meta name='subject' content="Blogs" />
            <meta name="rating" content="General" />
            <meta name="OWNER" type="email" value="hello@sisgain.ae" />
            <meta content="all" name="googlebot-Image" />
            <meta name="rating" content="5" />

            <script type="application/ld+json">
                {JSON.stringify({
                    "@context": "https://schema.org",
                    "@type": "BlogPosting",
                    "mainEntityOfPage": {
                        "@type": "WebPage",
                        "@id": `https://sisgain.ae/blogs/${post.url}`,
                    },
                    "headline": `{${post.title}}`,
                    "description": `{${post.description}}`,
                    "image": `https://blogbackend.sisgain.com/${post.banner_image}`,
                    "author": {
                        "@type": "Person",
                        "name": `{${post.authorName}}`,
                    },
                })}
            </script>

            <script type="application/ld+json">
                {JSON.stringify({
                    "@context": "https://schema.org/",
                    "@type": "WebSite",
                    "name": "SISGAIN",
                    "url": "https://sisgain.ae",
                    "keywords": post.keywords,
                    "potentialAction": {
                        "@type": "SearchAction",
                        "target": `https://sisgain.ae/blogs/${post.url}{search_term_string}`,
                        "query-input": "required name=search_term_string"
                    }
                })}
            </script>

            <script type="application/ld+json">
                {JSON.stringify({
                    "@context": "https://schema.org/",
                    "@type": "BreadcrumbList",
                    "itemListElement": [{
                        "@type": "ListItem",
                        "position": 1,
                        "name": "Home",
                        "item": "https://sisgain.ae/"
                    }, {
                        "@type": "ListItem",
                        "position": 2,
                        "name": "Blogs",
                        "item": "https://sisgain.ae/blogs"
                    }, {
                        "@type": "ListItem",
                        "position": 3,
                        "name": `${post.title}`,
                        "item": `https://sisgain.ae/blogs/${post.url}`
                    }]
                })}
            </script>

            {faqJsonLd && (
                <script type="application/ld+json">
                    {JSON.stringify(faqJsonLd)}
                </script>
            )}

        </Helmet>
    );
};
