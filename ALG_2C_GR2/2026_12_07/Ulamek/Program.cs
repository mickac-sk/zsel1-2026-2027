/* 1. Zdefiniować klasę Ulamek z publicznymi polami licznik i mianownik (typ int) oraz konstruktorem ustawiającym obie dane.
 * Dodać publiczną metodę Wartosc() zwracającą wartość ułamka jako double oraz publiczną metodę Pokaz() wypisującą go w postaci licznik/mianownik.
 * 2. Zahermetyzować klasę popez zmiane dostępu do pól i dodac do nich właściwości. Setter mianownika ma odrzucać wartość 0 - w takim wypadku ustawia mianownik na 1. (Poprawic również konstruktor).
 * 3. Dodać publiczną metodę Skroc() sprowadzającą ułamek do postaci nieskracalnej. Należy wykorzystać prywatną metodę pomocniczą Nwd(int a, int b) (algorytm Euklidesa). Ta metoda ma być niewidoczna z zewnątrz.
 * 4. Dodać publiczne metody Dodaj(Ulamek inny) i Pomnoz(Ulamek inny) zwracające nowy obiekt Ulamek będący wynikem działania (oryginały bez zmian). Wynik dodawania należy skrócić.
 * 5. Dodać konstruktor kopiujący, statyczne pole zliczające liczbę utworzonych obiektów Ulamek. Odczyt pola poprzez statyczną publiczną właściwość.
 */

class Ulamek
{
    private static int liczbaUlamkow = 0;
    private int licznik;
    private int mianownik;

    public static int LicznikUlamkow { get { return liczbaUlamkow; } }

    public int Licznik
    {
        get
        {
            return licznik;
        }
        set
        {
            licznik = value;
        }
    }

    public int Mianownik
    {
        get
        {
            return mianownik;
        }
        set
        {
            if(value != 0)
            {
                mianownik = value;
            }
            else
            {
                mianownik = 1;
            }
        }
    }

    public Ulamek(int licznik, int mianownik)
    {
        Licznik = licznik;
        Mianownik = mianownik;
        liczbaUlamkow++;
    }

    // Przykład konstruktora kopiującego
    public Ulamek(Ulamek org) : this(org.Licznik, org.Mianownik)
    {
    }

    public Ulamek(int licznik) : this(licznik, 1) { }

    public double Wartosc()
    {
        return (double)licznik / mianownik;
    }

    public void Pokaz()
    {
        Console.WriteLine($"{licznik}/{mianownik}");
    }

    public void Skroc()
    {
        int d = Nwd(Licznik, Mianownik);
        Licznik /= d;
        Mianownik /= d;
    }

    public Ulamek Dodaj(Ulamek inny)
    {
        int l = Licznik * inny.Mianownik + inny.Licznik * Mianownik;
        int m = Mianownik * inny.Mianownik;
        Ulamek wynik = new Ulamek(l, m);
        wynik.Skroc();
        return wynik;
    }

    public Ulamek Pomnoz(Ulamek inny)
    {
        int l = Licznik * inny.Licznik;
        int m = Mianownik * inny.Mianownik;

        Ulamek wynik = new Ulamek(l, m);
        wynik.Skroc();
        return wynik;
    }

    private int Nwd(int a, int b)
    {
        a = Math.Abs(a);
        b = Math.Abs(b);

        while(b != 0)
        {
            int tmp = b;
            b = a % b;
            a = tmp;
        }
        if(a == 0)
        {
            return 1;
        }
        return a;
    }
}

class Program
{
    static void Main()
    {
        Ulamek u1 = new Ulamek(4, 5);
        Ulamek u2 = new Ulamek(8, 1);
        Ulamek u3 = new Ulamek(0, 52);
        Ulamek u4 = new Ulamek(521, 0);

        Console.WriteLine("Ilość ułamków w programie: " + Ulamek.LicznikUlamkow);

        u1.Pokaz();
        Console.WriteLine(u1.Wartosc());
        Console.WriteLine();
        u2.Pokaz();
        Console.WriteLine(u2.Wartosc());
        Console.WriteLine();
        u3.Pokaz();
        Console.WriteLine(u3.Wartosc());
        Console.WriteLine();
        u4.Pokaz();
        Console.WriteLine(u4.Wartosc());
        Console.WriteLine();

        Ulamek u5 = new Ulamek(100, 50);
        u5.Pokaz();
        Console.WriteLine(u5.Wartosc());
        u5.Skroc();
        u5.Pokaz();
        Console.WriteLine(u5.Wartosc());

        Ulamek wynik1 = u1.Dodaj(u2);
        wynik1.Pokaz();
        Ulamek wynik2 = u1.Pomnoz(u2);
        wynik1.Pokaz();

        Ulamek kopia_u1 = u1; // u1 = 4/5
        u1.Licznik = 14;

        u1.Pokaz();
        kopia_u1.Pokaz();

        Ulamek kopia2_u1 = new Ulamek(u1); // u1 = 14/5
        u1.Licznik = 74;
        u1.Pokaz(); // 74/5
        kopia2_u1.Pokaz(); // 14/5

        Console.WriteLine("Ilość ułamków w programie: " + Ulamek.LicznikUlamkow);
    }
}