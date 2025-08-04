(function () {
    const firebaseConfig = {
        apiKey: "AIzaSyA6rXSu-yJKMuYUZQgkpogNg7uhUCGUmBg",
        authDomain: "sandip-1b43a.firebaseapp.com",
        projectId: "sandip-1b43a",
        storageBucket: "sandip-1b43a.appspot.com",
        messagingSenderId: "362604732117",
        appId: "1:362604732117:web:e90c4081e3e376b23d75d4",
        measurementId: "G-B1X6HJJLXX"
    };

    const app = firebase.initializeApp(firebaseConfig);
    const db = firebase.firestore();

    const siteUrl = se_feedback_vars.site_url;

    document.addEventListener('DOMContentLoaded', function () {
        const deactivateLinks = document.querySelectorAll('tr[data-slug="sticky-elementor"] .deactivate a');

        deactivateLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                document.getElementById('se-feedback-popup').style.display = 'block';
                window.originalDeactivateUrl = this.href;
            });
        });
    });

    window.submitSEFeedback = function () {
        const reason = document.getElementById('se-feedback-reason').value;
        const message = document.getElementById('se-feedback-message').value;
        const loader = document.getElementById('se-feedback-loader');

        loader.style.display = 'block';
        document.getElementById('se-submit-button').disabled = true;

        db.collection("deactivation_feedback").add({
            site: siteUrl,
            reason: reason,
            message: message,
            time: new Date()
        }).then(() => {
            window.location.href = window.originalDeactivateUrl;
        }).catch((error) => {
            console.error("Feedback error: ", error);
            window.location.href = window.originalDeactivateUrl;
        });
    };

    window.cancelSEFeedback = function () {
        document.getElementById('se-feedback-popup').style.display = 'none';
    };
})();
