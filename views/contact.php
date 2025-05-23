<?php require 'common/header.php'; ?>

<div class="w-[100vw] h-100 bg-[url('image/pexels-pixabay-416809.png')] bg-gray-300 bg-cover bg-center flex flex-col justify-center ps-30 gap-5">
    <div class="text-white text-6xl font-bold italic">CONTACT US</div>
</div>

<section class="mx-auto bg-gray-100 text-gray-800 py-16 px-6">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">

        <!-- Contact Form -->
        <div class="row-start-2 md:row-start-1">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Reach Out</h3>
            <form class="space-y-4">
                <input type="text" placeholder="Your Name" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <input type="email" placeholder="Email Address" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <input type="text" placeholder="Contact no" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <input type="text" placeholder="Subject" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <textarea placeholder="Your Message" rows="5" class="w-full p-3 rounded border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded w-full">Submit</button>
            </form>
        </div>

        <!-- Contact Info -->
        <div>
            <h2 class="text-4xl font-extrabold text-gray-900 mb-6">Contact Details</h2>
            <p class="mb-6 text-lg text-gray-600">
                Have a question about gear, gym setup, or partnerships? Our team is here to power your next move.
            </p>
            <ul class="space-y-4 text-base">
                <li><strong>📍 Address:</strong> 123 Steel Lane, Colombo 03, Sri Lanka</li>
                <li><strong>📞 Phone:</strong> <a href="tel:+94775551000" class="text-blue-600 hover:underline">+94 77 555 1000</a></li>
                <li><strong>📧 Email:</strong> <a href="mailto:info@steelmuscle.lk" class="text-blue-600 hover:underline">info@steelmuscle.lk</a></li>
                <li><strong>⏰ Hours:</strong> Mon–Sat: 9am – 6pm</li>
            </ul>
        </div>
        
        <div class="mx-auto col-span-2 container mb-8">

            <!-- Map Sections -->
            <div class="mt-16 grid md:grid-cols-2 gap-8">
                <!-- Kandy Branch -->
                <div>
                <h4 class="text-xl font-semibold mb-2">Kandy Branch</h4>
                <iframe
                    class="w-full h-64 rounded shadow"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126753.84752428737!2d80.5611161!3d7.2945432!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3664b046f3c41%3A0x24e5398e861dc6a5!2sKandy!5e0!3m2!1sen!2slk!4v1680000000000"
                    allowfullscreen=""
                    loading="lazy"
                ></iframe>
                </div>

                <!-- Galle Branch -->
                <div>
                <h4 class="text-xl font-semibold mb-2">Galle Branch</h4>
                <iframe
                    class="w-full h-64 rounded shadow"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126832.72331001091!2d80.1515048!3d6.0535196!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae1745f9c6dc4f7%3A0x7b40f7c3cdbe1dcb!2sGalle!5e0!3m2!1sen!2slk!4v1680000000001"
                    allowfullscreen=""
                    loading="lazy"
                ></iframe>
                </div>
            </div>
        </div>
    </div>

    <?php require 'common/footer.php'; ?>