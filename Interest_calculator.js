document.querySelector(".btn").addEventListener("click", function(e) {
    e.preventDefault(); // prevent form reload

    // Get user input values
    const P = parseFloat(document.getElementById("principal").value);
    const R = parseFloat(document.getElementById("rate").value);
    const T = parseFloat(document.getElementById("time").value);
   

    const isSimple = document.getElementById("simple").checked;
    const isCompound = document.getElementById("Compound").checked;

    let interest = 0;
    let total = 0;

    if (isSimple) {
        interest = (P * R * T) / 100;
        total = P + interest;
    } else if (isCompound) {
         const n= parseFloat(document.getElementById("freq-for-comp-cal").value);
        total = P * Math.pow(1 +( R /(n*100)), n*T);
        interest = total - P;
    } else {
        alert("Please select an interest type.");
        return;
    }

    // Output results
    document.getElementById("interest-result").innerText = "₹" + interest.toFixed(2);
    document.getElementById("total-result").innerText = "₹" + total.toFixed(2);
});