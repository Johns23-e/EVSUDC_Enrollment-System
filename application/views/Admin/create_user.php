<h2>Create User</h2>

<form method="post">

    <p>Fullname:</p>
    <input type="text" name="fullname" required>

    <p>Email:</p>
    <input type="email" name="email" required>

    <p>Password:</p>
    <input type="password" name="password" required>

    <p>Role:</p>
    <select name="role">
        <option value="FACULTY">FACULTY</option>
        <option value="SSG">SSG</option>
        <option value="CASHIER">CASHIER</option>
        <option value="REGISTRAR">REGISTRAR</option>
        <option value="STUDENTORG">STUDENTORG</option>
        <option value="LIBRARIAN">LIBRARIAN</option>
        <option value="ADMIN">ADMIN</option>
        <option value="INSTRUCTOR">INSTRUCTOR</option>
    </select>

    <p>Year:</p>
    <input type="number" name="year" value=0 readonly>

    <br><br>
    <button type="submit">Save</button>

</form>