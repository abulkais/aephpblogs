import React, { useEffect } from "react";

const CollectChat = () => {
  useEffect(() => {
    // Add Tawk.to script
    const timeoutId = setTimeout(() => {
      if (window.innerWidth > 576) {
        (function (w, d) {
          w.CollectId = "67627ee6d3925dd2f895b7e3";
          var h = d.head || d.getElementsByTagName("head")[0];
          var s = d.createElement("script");
          s.setAttribute("type", "text/javascript");
          s.async = true;
          s.setAttribute("src", "https://collectcdn.com/launcher.js");
          h.appendChild(s);
        })(window, document);
      }
    }, 5000); // 5000 milliseconds = 5 seconds
    return () => clearTimeout(timeoutId);
  }, []);

  return null; // No UI element is needed for the integration
};

export default CollectChat;
