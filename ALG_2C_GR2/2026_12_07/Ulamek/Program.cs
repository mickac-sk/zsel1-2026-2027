/* 1. Zdefiniować klasę Ulamek z publicznymi polami licznik i mianownik (typ int) oraz konstruktorem ustawiającym obie dane.
 * Dodać publiczną metodę Wartosc() zwracającą wartość ułamka jako double oraz publiczną metodę Pokaz() wypisującą go w postaci licznik/mianownik.
 * 2. Zahermetyzować klasę popez zmiane dostępu do pól i dodac do nich właściwości. Setter mianownika ma odrzucać wartość 0 - w takim wypadku ustawia mianownik na 1. (Poprawic również konstruktor).
 * 3. Dodać publiczną metodę Skroc() sprowadzającą ułamek do postaci nieskracalnej. Należy wykorzystać prywatną metodę pomocniczą Nwd(int a, int b) (algorytm Euklidesa). Ta metoda ma być niewidoczna z zewnątrz.
 */

class Ulamek
{
    private int licznik;
    private int mianownik;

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
    }

    public double Wartosc()
    {
        return (double)licznik / mianownik;
    }

    public void Pokaz()
    {
        Console.WriteLine($"{licznik}/{mianownik}");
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

    }
}