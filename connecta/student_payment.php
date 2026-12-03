<form action="process_payment.php" method="POST">
  <label for="student_id">Student ID:</label>
  <input type="number" name="student_id" required>

  <label for="amount">Amount (R):</label>
  <input type="number" step="0.01" name="amount" required>

  <label for="payment_method">Payment Method:</label>
  <select name="payment_method">
    <option value="cash">Cash</option>
    <option value="eft">EFT</option>
    <option value="card">Card</option>
  </select>

  <button type="submit">Submit Payment</button>
</form>