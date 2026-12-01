========================================================
 FIXED SCRIPTS - PowerShell 5.1 compatibility
========================================================

সমস্যা ছিল: স্ক্রিপ্টে em dash (—) অক্ষর ছিল। PowerShell 5.1
BOM ছাড়া UTF-8 ফাইলকে ANSI হিসেবে পড়ে, ফলে em dash-এর শেষ
বাইট কোটেশন চিহ্ন হয়ে স্ট্রিং মাঝপথে বন্ধ করে দিত।

এখন সব স্ক্রিপ্ট pure ASCII - PowerShell 7 আর 5.1 দুটোতেই চলবে।

--------------------------------------------------------
কী করবেন
--------------------------------------------------------
1. এই ফোল্ডারের সব .ps1 ফাইল কপি করুন
   F:\xampp\htdocs\hibav2\  এ (পুরোনোগুলোর উপর লিখে দিন)

2. lib\tools.ps1 কপি করুন
   F:\xampp\htdocs\hibav2\lib\  এ

3. তারপর PowerShell খুলে:

   cd F:\xampp\htdocs\hibav2
   powershell -ExecutionPolicy Bypass -File push-now.ps1

--------------------------------------------------------
পাবলিক রিপো বলে কি টোকেন লাগবে না?
--------------------------------------------------------
লাগবে। পাবলিক মানে যে কেউ পড়তে পারবে। পুশ করা মানে লেখা -
তার জন্য GitHub অবশ্যই প্রমাণ চাইবে আপনি কে।

পাবলিক হওয়ায় ফ্রি "fine-grained" টোকেনও চলবে:
  github.com/settings/tokens?type=beta
  -> Generate new token
  -> Repository access: Only select repositories -> hibav2
  -> Permissions -> Repository permissions -> Contents: Read and write
  -> Generate token -> কপি করুন

তারপর push-now.ps1 চালালে:
  Username: apishahin
  Password: (উপরের টোকেন পেস্ট করুন)

টোকেন শুধু Windows-এর credential store-এ থাকবে,
প্রজেক্ট ফোল্ডারে কিছু লেখা হবে না।
========================================================
